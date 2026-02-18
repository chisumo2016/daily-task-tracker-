# DAILY TASK TRACKER 
    Software Architecture
    Security 
    Decison- Making

    In previous section we learnt about the 
        Database Design - Migration and Modesl
        Customs Authentication   - No starter Kits 
        Docker
        Rate Limiting and Timing Attacks
# PART 2 
    Building the Main Business Logic 
        . Category and Task - CRUD Operations
        . Route Model Binding - With Custome Key
        . API Resources 
        . Authorization - Policies
        . Gates vs Policies - when to use each
        . Recurring Tasks  - Console Command

    AUTOMATION AND SCALE 
        . Artisan Command  - Recurring Task 
        . Task Scheduler  - Scheduling commands
        . Chukend Processing  - For Perfomances
        . Bulk Database Writes 

    REAL-WORLD REFACTORING 
        .Code Envloves 
        .Requirements Change

# BUILD FULL CRUD & UUID - CATEGORIES 
    . Routes need
        GET  / categories                           -> index    See all categories
        GET  / categories/create                    -> create   View create form
        POST  / categories                          -> store    Save the category
        GET  / categories/{categories}/edit         -> edit     View edit form
        PUT / categories/{category}                 -> update   Update category
        DELETE / categories/{categories}            -> destroy  Delete category
    
    . use single resource routes
        . Authenticate routes , add the route anly the authenticated
                 Route::resource('categories', CategoyController::class);
        . Command
                php artisan make:controller Admin/CategoryController --resource
                php artisan make:controller Admin/CategoryController --resource --model=Category
                php artisan make:controller Admin/CategoryController --resource --model=Category --requests
             

# FORM REQUEST 
    . Create the form request
        php artisan make:controller Admin/CategoryController --resource --model=Category --requests
# MODEL BINDING
     php artisan make:controller Admin/CategoryController --resource --model=Category --requests

# AUTO INCREAMENT ID 
        . ID can leak the scurity 
        . People can gues  the id no 
        . Let us UUID
        . Add the uuiid in user /task column
                php artisan make:migration add_uuid_to_tables
        .Migration will fail 
            php artisan migrate 

              SQLSTATE[23000]: Integrity constraint violation: 1062 Duplicate entry  ''

            php artisan migrate:fresh
        . Tell the model to listen the uui, by using traits ,use HasUuids ;
                public function uniqueIds(): array
                    {
                        return ['uuid'];
                    }


        .We tell the laravel the laravel we're using the UUUID , for model binding

             public function getRouteKeyName(): string
                {
                    return 'uuid';
                }
        . Use the traits
        .List the category , authenticated user

# SEEDER TEST DATA
    public function run(): void
    {
        for($i = 0 ; $i < 50 ; $i++){
            Category::create([
                'name' => 'Category ' .($i + 1),
                'user_id' => 1 //User::inRandomOrder()->first()->id,
            ]);
        }
    }

    php artisan db:seed
        http://daily-task-tracker.test/categories
        http://daily-task-tracker.test/categories?page=4

# TWO TYPES OF QUERY BUILDER
    . db facades 
             \DB::table('categories')->insert([]);
             \DB::table('categories')->insert([
                        'name' => 'Category ' .($i + 1),
                        'user_id' => 1 //User::inRandomOrder()->first()->id,
                    ]);

             \DB::table('categories')->insert([
                        [
                            'name' => 'Category ' .($i + 1),
                           'uuid' => Str::uuid(),
                            'user_id' => 1 //User::inRandomOrder()->first()->id,
                        ].
                        [
                            'name' => 'Category ' .($i + 1),
                            'uuid' => Str::uuid(),
                            'user_id' => 2 //User::inRandomOrder()->first()->id,
                        ].
                    ]);
                foe earch iteration

             \DB::table('categories')->get();
             \DB::table('categories')->where()->join('');
             \DB::table('categories')->paginate();
             \DB::table('categories')->newQuery()
        More complex query 
    . Eloquent models;

    .Store 
          1:   public function store(StoreCategoryRequest $request)
                {
                    $category = $request->validated();
            
                    $category = new Category();
                    $category->name = $category['name'];
                    $category->user_id = $request->user()->id;//$category['user_id'];
                    $category->save();
                    
                }

          2: Associate the user in category model 
             public function store(StoreCategoryRequest $request)
            {
                $category = $request->validated();
        
                $category = new Category();
                $category->name = $category['name'];
                $category->user()->associate($request->user());
                $category->save();
        
            }

        3: using the create method
            public function store(StoreCategoryRequest $request)
            {
                $categoryData = $request->validated();
                
                $category = Category::create($categoryData);
        
            }

            Problem of this doesn't include the user id , create will not set the user id automaticatlly .


        4: Eloquent model 
                public function store(StoreCategoryRequest $request)
                {
                    $categoryData = $request->validated();
            
                    $category = $request->user()->categories()->create($categoryData);

                }

            We're getting the categories relationship from user model . Add the user_id automally
    
# BLADE TEMPLATE

    CLAUDE CODE

# MASS ASSIGMENT 
    Tell the laravel to use the mass assigment
    . Order by latest , can be done in two ways
             public function index(Request $request)
            {
                $user = $request->user();
        
                $categories = $user->categories()->orderBy('created_at', 'desc')->paginate();
        
                return view('admin.pages.categories.index', compact('categories'));
            }

         public function index(Request $request)
            {
                $user = $request->user();
        
                $categories = $user->categories()->latest()->paginate();
        
                return view('admin.pages.categories.index', compact('categories'));
        
            }







        
