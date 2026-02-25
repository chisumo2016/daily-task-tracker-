# INSTALL LARAVEL BOOST
        M C P
        Install boost via composer 
            composer require laravel/boost --dev
            php artisan breeze:install

# MODEL CONTEXT PROTOCOL
    Perfrom database query
    Read log file 
    Read browser log 
    Run artisan command 

# CRUD TASKS 
    uild a complete task management feature for this daily tasks tracker app following the existing CategoryController pattern in @app/Http/Controllers/CategoryController.php     
    .Implement full CRUD operations for tasks including create , read , update and delete , plus add a method to toggle task completion status .Create a TaskPolicy for              
    authorization, StoreTaskRequest and UpdateTaskRequest for validation, and ensure users can only manage their own tasks .For the UI , create a clean table with filters for       
    completion status  (completed/incomplete), category drop down , and data range (from/to) .Use tailwind CSS V4 to match existing styles . Build reusable blade components to      
    avoid code duplication . Add proper routes with UUID-based route model binding and policy middleware . Add a Tasks navigation link in navigation menu. Follow Laravel's best     
    practice, use simple code , and laverage the latest laravel 12 features .

         php artisan route:list --path=tasks 2>&1     
    ───────────────────────────────────────────────────────────────────────────────────────  
    
    php artisan make:resource API/TaskResource
        return view('admin.pages.tasks.edit', ['task' => $task->toResource()->resolve(), 'categories' => $categories]);
    
            public function edit(Task $task): View
            {
                $task->load('category');
        
                $categories = $task->user->categories()->orderBy('name')->get()->toResourceCollection()->resolve();
        
                 return view('admin.pages.tasks.edit', compact('task', 'categories'));
        
            }


         public function edit(Task $task): View
            {
                $task->load('category');
        
                $categories = $task->user->categories()->orderBy('name')->pluck('name', 'uuid')->toarray();
        
                 return view('admin.pages.tasks.edit', compact('task', 'categories'));
        
            }

# CONSOLE COMMANDS
