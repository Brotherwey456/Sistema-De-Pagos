# 🔍 Análisis Completo — Sistema de Nómina (Payroll System)

## Resumen Ejecutivo

Tu sistema de nómina es un **MVC artesanal en PHP puro** corriendo sobre XAMPP (Apache + MariaDB). Tiene una estructura decente para un primer MVP, pero presenta **problemas críticos de seguridad**, carencias arquitectónicas importantes y oportunidades de mejora significativas en lógica de negocio y UX.

> [!IMPORTANT]
> He leído **cada línea de código** del sistema: 7 controllers, 5 models, 12 vistas, 2 archivos JS, 3 archivos de configuración, 1 SQL schema, el router, el template engine y la herramienta de passwords. El análisis a continuación es exhaustivo.

---

## Arquitectura Actual

```mermaid
graph TD
    subgraph "Entry Point"
        A[".htaccess (URL rewrite)"] --> B["index.php"]
    end
    subgraph "Core"
        B --> C["EnlacesController"]
        C --> D["Router"]
        D --> E["routes.php"]
        C --> F["template.php"]
    end
    subgraph "MVC Modules"
        F --> G["Views (PHP + inline JS)"]
        G -->|"AJAX $.post"| H["Controllers (PHP)"]
        H --> I["Models (PDO)"]
        I --> J["Conexion (Singleton)"]
        J --> K["MariaDB (payroll_db)"]
    end
    subgraph "Auth"
        L["$_SESSION"] -.-> H
    end
    
    style A fill:#e74c3c,color:#fff
    style L fill:#f39c12,color:#fff
```

### Inventario de Componentes

| Capa | Archivos | Observación |
|------|----------|-------------|
| **Config** | [config.php](file:///c:/xampp/htdocs/templateSoftware/config/config.php), [conex.php](file:///c:/xampp/htdocs/templateSoftware/config/conex.php), [routes.php](file:///c:/xampp/htdocs/templateSoftware/config/routes.php) | Sin `.env`, credenciales hardcodeadas |
| **Core** | [BaseController.php](file:///c:/xampp/htdocs/templateSoftware/app/core/BaseController.php), [Router.php](file:///c:/xampp/htdocs/templateSoftware/app/core/Router.php) | Mínimo viable, sin middleware |
| **Controllers** | [AuthController](file:///c:/xampp/htdocs/templateSoftware/app/controllers/AuthController.php), [UserController](file:///c:/xampp/htdocs/templateSoftware/app/controllers/UserController.php), [EmployeeController](file:///c:/xampp/htdocs/templateSoftware/app/controllers/EmployeeController.php), [ConceptController](file:///c:/xampp/htdocs/templateSoftware/app/controllers/ConceptController.php), [AttendanceController](file:///c:/xampp/htdocs/templateSoftware/app/controllers/AttendanceController.php), [PayrollController](file:///c:/xampp/htdocs/templateSoftware/app/controllers/PayrollController.php), [EnlacesController](file:///c:/xampp/htdocs/templateSoftware/app/controllers/enlacesController.php) | Sin CSRF, sin rate limiting |
| **Models** | [UserModel](file:///c:/xampp/htdocs/templateSoftware/app/models/UserModel.php), [EmployeeModel](file:///c:/xampp/htdocs/templateSoftware/app/models/EmployeeModel.php), [ConceptModel](file:///c:/xampp/htdocs/templateSoftware/app/models/ConceptModel.php), [AttendanceModel](file:///c:/xampp/htdocs/templateSoftware/app/models/AttendanceModel.php), [PayrollModel](file:///c:/xampp/htdocs/templateSoftware/app/models/PayrollModel.php) | Inyección SQL en `generateDetails()` |
| **Views** | 6 módulos + login + menu + error + denied | JS inline, sin XSS escaping consistente |
| **Database** | 5 tablas: `users`, `employees`, `payroll_concepts`, `payrolls`, `payroll_details`, `attendance` | Buen diseño relacional, faltan triggers/logs |

---

## 🚨 Hallazgos por Severidad

### 🔴 CRÍTICOS — Seguridad (Resolver Inmediatamente)

#### 1. SQL Injection en PayrollModel::generateDetails()
```php
// PayrollModel.php línea 62 — Variable $empId interpolada directamente en SQL
$sb = $this->db->query("SELECT salary_base FROM employees WHERE id = $empId")->fetchColumn();
```
> [!CAUTION]
> Aunque `$empId` viene de un array de enteros generado internamente, es un patrón peligroso. Si en el futuro alguien pasa un ID desde el frontend, hay SQL injection directo. **Debe usar prepared statements.**

#### 2. Acceso Directo a Controllers sin Autenticación
```php
// AuthController.php, UserController.php, etc. — Todos usan este patrón:
if (isset($_POST['action'])) {
    $controller = new UserController();
    $controller->ejecutar($_POST['action'], $_POST);
}
```
> [!CAUTION]
> Cualquier persona puede hacer `POST` directo a `app/controllers/UserController.php` sin pasar por el router. El `UserController` **no verifica autenticación** en ningún método — cualquiera puede listar, crear, editar o eliminar usuarios simplemente enviando un POST HTTP. Esto es una **vulnerabilidad grave**.

#### 3. Ausencia Total de Protección CSRF
- Ningún formulario tiene tokens CSRF
- Cualquier sitio malicioso puede hacer peticiones POST al sistema si el usuario tiene sesión activa

#### 4. Exposición de `password_tool.php` en Producción
```php
// tools/password_tool.php — Accesible públicamente sin autenticación
// URL: http://localhost/templateSoftware/tools/password_tool.php
```
> [!WARNING]
> Esta herramienta debería estar protegida o eliminada en producción.

#### 5. Contraseñas en Texto Plano Aceptadas
```php
// UserModel.php línea 41-43
$info = password_get_info($stored);
$valid = ($info['algo'] > 0)
    ? password_verify($password, $stored)
    : ($password === $stored);  // ← Acepta comparación directa
```
El fallback de comparación directa significa que si una contraseña se guardó sin hash, el sistema la acepta.

---

### 🟠 ALTOS — Arquitectura y Diseño

#### 6. Router que NO Rutea API Calls
El `Router` solo resuelve **vistas**. Los AJAX calls van directo a los archivos PHP de los controllers, saltándose toda la capa de routing, autenticación y control de acceso.

```
Frontend → $.post('app/controllers/EmployeeController.php') → PHP directo
           ↑ Esto ignora completamente el Router
```

#### 7. Control de Acceso Incompleto en API
- El menú del sidebar muestra **todos** los enlaces sin importar el rol
- El `Router` verifica roles para **vistas**, pero los controllers API solo verifican si hay sesión, no el rol
- Un `analyst` puede crear/eliminar empleados, nóminas, etc. vía AJAX directo

#### 8. Ausencia de Autoloader
```php
// index.php
require_once 'app/core/BaseController.php';
require_once 'app/core/Router.php';
require_once 'app/controllers/enlacesController.php';
```
Sin autoloader PSR-4, cada archivo hace `require_once` manualmente. Esto no escala.

#### 9. JavaScript Inline en las Vistas
Todo el JavaScript está embebido dentro de los archivos PHP de las vistas (dentro de `<script>` tags). Esto impide:
- Cacheo del browser
- Minificación
- Testing
- Reutilización

#### 10. Inconsistencia de Nombrado
| Archivo | Patrón |
|---------|--------|
| `enlacesController.php` | camelCase (español) |
| `EmployeeController.php` | PascalCase (inglés) |
| `usuarios/usuarios.php` | español |
| `employees/employees.php` | inglés |
| Rutas: `empleados`, `conceptos`, `asistencia` | español |
| Columnas DB: `first_name`, `salary_base` | inglés |

---

### 🟡 MEDIOS — Lógica de Negocio

#### 11. Eliminación Física (Hard Delete) en Todas las Entidades
```php
// EmployeeModel.php
public function delete($id) {
    $sql = "DELETE FROM employees WHERE id = :id";
}
// UserModel.php
public function deleteUser($id) {
    $sql = "DELETE FROM users WHERE id = :id";
}
```
> [!WARNING]
> La tabla `employees` tiene columna `deleted_at` (soft delete), pero el código **nunca la usa** — hace `DELETE FROM` directo. Además, si eliminas un empleado que tiene nóminas procesadas, se pierden los datos históricos (CASCADE).

#### 12. Nómina No Integra Asistencia en el Cálculo
```php
// PayrollModel::generateDetails() — Calcula todos los conceptos sin considerar:
// - Días trabajados vs días del período
// - Ausencias (no descuenta)
// - Tardanzas (no penaliza)
// - Horas extras (concepto fijo porcentual, no calculado real)
```
El sistema **registra** asistencia pero **no la usa** para calcular la nómina. El concepto "Horas Extras" se calcula como un porcentaje fijo del salario base, no por horas realmente trabajadas.

#### 13. No Se Puede Modificar una Nómina en Borrador
No hay funcionalidad para:
- Recalcular una nómina
- Agregar/quitar empleados de una nómina existente
- Editar montos individuales
- Reversar una nómina procesada

#### 14. Reporte con Producto Cartesiano
```sql
-- PayrollModel::getReport() — JOIN con attendance genera duplicados
LEFT JOIN attendance a ON a.employee_id = e.id 
    AND a.date BETWEEN p.period_start AND p.period_end
```
Si un empleado tiene 8 conceptos y 11 días de asistencia, el reporte genera **88 filas** (8×11) para un solo empleado. El `total` que se calcula en el frontend estará multiplicado por la cantidad de días de asistencia.

#### 15. `EmployeeModel::getAll()` NO Filtra por `deleted_at`
```php
// EmployeeModel.php línea 16
$sql = "SELECT id, cedula, first_name, last_name, salary_base, hire_date, status, deleted_at
        FROM employees";
// No tiene WHERE deleted_at IS NULL
```
Muestra empleados "eliminados" (soft-deleted) mezclados con los activos.

#### 16. `EmployeeModel::getAll()` NO Filtra por Status
Cuando se genera una nómina, `$empModel->getAll()` trae **todos** los empleados incluyendo los inactivos. Debería filtrar `WHERE status = 'active'`.

---

### 🔵 BAJOS — UX, Mantenibilidad y Buenas Prácticas

#### 17. Alertas con `alert()` Nativo
Todos los mensajes de éxito/error usan `alert()` del browser. Deberían usar toast notifications o modales con mejor UX.

#### 18. Sin Paginación
Las tablas cargan **todos** los registros. Con 1000+ empleados, la experiencia será terrible.

#### 19. Sin Validación Frontend
No hay validación HTML5 real ni validación JS antes de enviar (excepto el login). Ejemplos:
- Formato de cédula
- Salario mínimo/máximo
- Email duplicado

#### 20. Sin Logs / Auditoría
No hay registro de quién hizo qué y cuándo:
- Quién creó/modificó un empleado
- Quién eliminó una nómina
- Historial de cambios de salario

#### 21. Sin Confirmación de Eliminación con Contexto
La eliminación usa `confirm()` genérico sin mostrar qué se va a eliminar.

#### 22. `editarUsuario()` Carga Todos los Usuarios para Buscar Uno
```javascript
// usuarios.php línea 149
function editarUsuario(id) {
    $.post('app/controllers/UserController.php', { action: 'listar' }, function(resp) {
        var user = resp.data.find(function(u) { return u.id == id; });
    });
}
```
Debería usar una acción `obtener` (como sí existe en `EmployeeController` y `ConceptController`).

#### 23. Duplicate Logout Handler
El logout está implementado tanto en [menu.js](file:///c:/xampp/htdocs/templateSoftware/public/js/menu.js) como duplicado dentro de [usuarios.php](file:///c:/xampp/htdocs/templateSoftware/app/views/page/usuarios/usuarios.php#L117-L123).

#### 24. No Hay Exportación a PDF
Solo se exporta a CSV. Un sistema de nómina profesional necesita recibos de pago en PDF.

#### 25. Directorio `public/css/` Vacío
No hay CSS propio. Todo depende del CSS del template AdminBSB Material Design.

#### 26. Sin Meta Description ni SEO Básico
[header.php](file:///c:/xampp/htdocs/templateSoftware/app/template/header.php) solo tiene `<title>Payroll System</title>` sin meta tags.

#### 27. `Conexion` Tiene Propiedad `$instancia` No Utilizada
```php
// conex.php línea 5
private static $instancia = null; // Nunca se usa
```

#### 28. No Se Usan Transacciones en Operaciones Compuestas
`PayrollModel::generateDetails()` hace múltiples INSERTs sin transacción. Si falla a mitad de camino, quedan datos parciales.

#### 29. Sin Manejo de Errores en el Frontend
```javascript
// Patrón de todos los AJAX calls — sin handler de error consistente
$.post('url', data, function(r) {
    if (r.success) { /* ok */ }
    else { alert(r.message); }
}, 'json');
// No hay .fail() para errores de red/servidor
```

#### 30. `die()` en Conexión de BD
```php
// conex.php línea 26
die('Error de conexión: ' . $e->getMessage());
```
Expone detalles del error de conexión al usuario. En producción debería loguearlo y mostrar un mensaje genérico.

---

## Mapa de Base de Datos

```mermaid
erDiagram
    users ||--o{ payrolls : "processed_by"
    employees ||--o{ attendance : "has"
    employees ||--o{ payroll_details : "has"
    payrolls ||--o{ payroll_details : "contains"
    payroll_concepts ||--o{ payroll_details : "defines"
    
    users {
        int id PK
        varchar username UK
        varchar email UK
        varchar password_hash
        enum role "admin|manager|analyst"
        enum status "active|inactive"
        datetime last_login
    }
    employees {
        int id PK
        varchar cedula UK
        varchar first_name
        varchar last_name
        decimal salary_base
        date hire_date
        enum status "active|inactive"
        timestamp deleted_at "⚠ Nunca usado"
    }
    payroll_concepts {
        int id PK
        varchar name
        enum type "assignment|deduction"
        enum calc_type "fixed|percentage"
        decimal value
        enum status "active|inactive"
    }
    payrolls {
        int id PK
        date period_start
        date period_end
        date payment_date
        int processed_by_user_id FK
        decimal total_amount
        enum status "draft|processed"
    }
    payroll_details {
        int id PK
        int payroll_id FK
        int employee_id FK
        int concept_id FK
        decimal final_amount
    }
    attendance {
        int id PK
        int employee_id FK
        date date
        time check_in
        time check_out
        enum status "present|absent|late|justified"
    }
```

---

## 📋 Plan de Mejoras Propuesto

### Fase 1 — Seguridad Crítica (Prioridad Máxima)

#### [MODIFY] [PayrollModel.php](file:///c:/xampp/htdocs/templateSoftware/app/models/PayrollModel.php)
- Reemplazar la query con variable interpolada en `generateDetails()` por prepared statement
- Envolver `generateDetails()` en una transacción `BEGIN/COMMIT/ROLLBACK`

#### [MODIFY] Todos los Controllers
- Agregar verificación de autenticación (sesión) en `UserController`
- Agregar verificación de **rol** en todos los controllers según las reglas de `routes.php`
- Implementar tokens CSRF en cada petición

#### [NEW] `app/core/Middleware.php`
- Middleware de autenticación centralizado
- Middleware de autorización por rol
- Generación y validación de CSRF tokens

#### [MODIFY] [conex.php](file:///c:/xampp/htdocs/templateSoftware/config/conex.php)
- Cambiar `die()` por logging + respuesta JSON de error genérica
- Eliminar la propiedad `$instancia` no utilizada

#### [DELETE o PROTEGER] [password_tool.php](file:///c:/xampp/htdocs/templateSoftware/tools/password_tool.php)
- Agregar verificación de autenticación admin o eliminar en producción

---

### Fase 2 — Arquitectura y Routing

#### [MODIFY] [Router.php](file:///c:/xampp/htdocs/templateSoftware/app/core/Router.php)
- Agregar rutas API (`POST /api/employees`, `POST /api/payroll`, etc.)
- Centralizar el despacho de controllers para que todo pase por el router

#### [NEW] `app/core/ApiRouter.php`
- Router dedicado para peticiones AJAX
- Mapeo de `module + action → Controller::method()`
- Verificación de autenticación y rol antes de ejecutar

#### [MODIFY] [index.php](file:///c:/xampp/htdocs/templateSoftware/index.php) + [.htaccess](file:///c:/xampp/htdocs/templateSoftware/.htaccess)
- Todo el tráfico (vistas + API) debe pasar por `index.php`
- Agregar regla para rutas API: `api/module/action`

#### [NEW] `app/core/Autoloader.php`
- Autoloader PSR-4 para no hacer `require_once` manual en cada archivo

---

### Fase 3 — Lógica de Negocio

#### [MODIFY] [EmployeeModel.php](file:///c:/xampp/htdocs/templateSoftware/app/models/EmployeeModel.php)
- `getAll()`: Filtrar `WHERE deleted_at IS NULL AND status = 'active'` por defecto
- `delete()`: Implementar soft delete real (`UPDATE SET deleted_at = NOW()`)
- Agregar método `getActiveEmployees()` para la generación de nóminas

#### [MODIFY] [PayrollModel.php](file:///c:/xampp/htdocs/templateSoftware/app/models/PayrollModel.php)
- `generateDetails()`: Integrar datos de asistencia en el cálculo
- Calcular horas extras basadas en asistencia real (check_in, check_out)
- Descontar ausencias no justificadas
- `getReport()`: Corregir el producto cartesiano (usar subqueries o separar reportes)
- Agregar método `recalculate()` para nóminas en borrador

#### [MODIFY] [UserModel.php](file:///c:/xampp/htdocs/templateSoftware/app/models/UserModel.php)
- Eliminar el fallback de comparación directa de contraseñas
- `deleteUser()`: Soft delete en lugar de hard delete

#### [NEW] Tabla `audit_log` en la BD
- Registrar operaciones CRUD con: usuario, tabla, acción, datos anteriores, datos nuevos, timestamp

---

### Fase 4 — Frontend y UX

#### [NEW] `public/js/app.js`
- Módulo centralizado de AJAX con manejo de errores, CSRF token, y loading states
- Sistema de toast notifications (reemplazar `alert()`)
- Funciones helper reutilizables

#### [MODIFY] Todas las vistas
- Extraer JavaScript inline a archivos `.js` separados por módulo
- Agregar paginación (client-side o server-side)
- Agregar validación frontend antes de enviar
- Mejorar las confirmaciones de eliminación con contexto

#### [MODIFY] [menu.php](file:///c:/xampp/htdocs/templateSoftware/app/views/page/menu.php)
- Renderizar menú dinámicamente según el rol del usuario (ocultar opciones no autorizadas)

#### [MODIFY] [usuarios.php](file:///c:/xampp/htdocs/templateSoftware/app/views/page/usuarios/usuarios.php)
- Refactorizar `editarUsuario()` para usar acción individual `obtener`
- Eliminar el handler de logout duplicado

---

### Fase 5 — Nuevas Funcionalidades

#### [NEW] Generación de Recibos de Pago (PDF)
- Librería: TCPDF o Dompdf
- Recibo individual por empleado con desglose de asignaciones y deducciones

#### [NEW] Dashboard Mejorado
- Gráficos con Chart.js:
  - Evolución de gasto de nómina mensual
  - Distribución de asistencia
  - Top 5 conceptos por monto
- KPIs en tiempo real

#### [NEW] Módulo de Departamentos
- Tabla `departments` 
- Asignar empleados a departamentos
- Reportes por departamento

#### [NEW] Historial de Salarios
- Tabla `salary_history` para rastrear cambios salariales
- Trigger automático al actualizar `salary_base`

---

### Fase 6 — Normalización y Limpieza

| Acción | Detalle |
|--------|---------|
| Normalizar idioma | Definir inglés O español para todo (código, DB, rutas, UI) |
| Normalizar nombres de archivos | `enlacesController.php` → `EnlacesController.php` |
| Agregar `.env` | Mover credenciales de BD fuera del código |
| Agregar `composer.json` | Gestión de dependencias (TCPDF, PHPMailer, etc.) |
| Agregar `.gitignore` | Excluir config local, vendor, etc. |

---

## Verificación

### Automated Tests
- Probar cada endpoint API con peticiones POST directas verificando autenticación
- Probar la generación de nómina con datos de ejemplo
- Probar que roles no autorizados no pueden acceder a funciones restringidas

### Manual Verification  
- Verificar que el SQL injection en `generateDetails()` esté corregido
- Probar flujo completo: login → crear empleado → registrar asistencia → generar nómina → procesar → ver reporte
- Verificar que el reporte no tenga duplicados por producto cartesiano

---

## Open Questions

> [!IMPORTANT]
> **¿Cuál es tu prioridad?** — Este plan tiene ~6 fases. ¿Quieres que ataque todo secuencialmente o prefieres enfocarte en un área específica? Las opciones son:
> 1. **Solo seguridad** (Fase 1) — lo mínimo para no tener brechas
> 2. **Seguridad + Arquitectura** (Fases 1-2) — base sólida
> 3. **Todo el backend** (Fases 1-3) — sistema robusto
> 4. **Ciclo completo** (Fases 1-6) — sistema profesional de producción

> [!IMPORTANT]
> **¿El sistema va a producción real?** — Si es para un entorno académico, la Fase 1 puede ser más ligera. Si es para una empresa real, la seguridad es innegociable.

> [!IMPORTANT]
> **¿Quieres mantener la mezcla español/inglés o normalizar a uno solo?** — Esto afecta la cantidad de archivos a modificar.

> [!IMPORTANT]
> **¿Hay más funcionalidades planeadas?** — Por ejemplo: vacaciones, préstamos a empleados, bonos especiales, tipos de nómina (quincenal/mensual), multi-empresa.
