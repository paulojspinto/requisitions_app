# Final Project - EFA Cesae

## Web Application - Equipment Request Management

## Team S
 - Paulo Pinto

## Requirements: 

- Portal with login and registration page
- Backoffice for managing users, equipment and requests.
- 3 types of users (Administrator, Technician and User).
- Administrator account with total access.
- Requests can be made by users or technicians.
- User management panel for the administrator
- Request submission and viewing panel with various status filters for technicians.
- Technicians manage requests
- Technicians can modify requests still pending approval.
- User can cancel requests still pending approval.
- Reference field and serial number for equipment is optional.
- Shows available stock for request to users.
- Pending requests reserve stock.
- Send notification to user when request is not approved.
- Send notifications for expired requests and low stock.
- Parameter to define alert email.
- Low stock parameter by percentage.
- Bulk import equipment, Excel sheet.
- Management via Webservice (Background).
- Use Cesae colors in layout.


## :rotating_light: To Do:



## :white_check_mark: Done:
- [x] Middlewares 
- [x] Complete Migrations
- [x] Login Page
- [x] Registration Page
- [x] Create project. 
- [x] Integrate AdminLTE. 
- [x] Gate Permissions 
- [x] AdminLTE Menus 
- [x] AdminLTE Datatables
- [x] AdminLTE Tab Mode
- [x] Translation system
- [x] Timezone configuration for Portugal
- [x] AppConfig parameter reading function 
- [x] Email sending integration. 
- [x] Created 'management' middleware 
- [x] Account management page for users 
- [x] Account management page for Administrator 
- [x] User type management page 
- [x] User function management page 
- [x] APP parameters management page 
- [x] CRUD UserFunction 
- [x] CRUD UserType 
- [x] CRUD AppConfig
- [x] CRUD UserAccount
- [x] AppConfigSeeder
- [x] Request requests page (FrontEnd User) 
- [x] Request management page (BackEnd User) 
- [x] Seeds
- [X] CRUD
- [x] Brand and Model management page
- [x] Equipment management page
- [x] Email sending triggers.
- [x] Equipment import via Excel file
- [x] Webservice [Optional]
- [x] CSS adjustment
- [x] Functional tests
- [x] Create Documentation
- [x] Extend request button [Optional]
- [x] Validate translations
- [x] Add way to control delivery and return states of equipment (Equip_lines)
- [x] When editing/creating equipment with a reference, update descriptions of equipment with same ref.
- [x] In users, list requests from each user (Open / Closed, pagination 5)
- [x] In equipment have possibility to list history (where the equipment went).
- [x] Possibility for Technician to edit pending requests.
- [x] Add tab for Technician/Admin to show all requests (don't show level_id 5 expired).




## Examples:
Call AppConfig parameters in blade templates:
```php
{{ App\App_config::GetAppConfig() }}
```

Include alerts in pages:
In the line following @section('content')

```php
@include('sweetalert::alert')
```

Add translations in tables

```php
$config['language']  = [ 'url' => 'https://cdn.datatables.net/plug-ins/1.13.1/i18n/pt-PT.json' ];
 :config="$config"  <- add to table
```



