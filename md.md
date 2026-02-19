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

# AUTHORIZATION  POLICIES / PERMISSIONS   - FOR SECURITY ISSUES

    AUTHENTICATION VS  AUTHORIZATION
        User 
        |
        |
        AUTHENTICATION
            .Who are you ?
            Verify identinty:

                : Email & Password
                : Login credentials
                : Session
            Answer: You are John Doe

        AUTHORIZATION  

            . what can you do ?
            Chech permissions:
                : Can you view this ?
                : Can you edit this ?
                : Can you delete this ?
            Answer : You can view but not delete 

            |
            |
        Access
            Granted / Denied 

        Authentication isnot equal to Authorization
        Identity  isnot equal to Permission

    AUTHENTICATION COMES FIRST

    Me as main user , I can delete some information ,this is big security concern .
    Prevent it manual in controller
           if ($category->user_id !== auth()->id()) {
                abort(403);
            }

          2: Via Request class
                  public function authorize(): bool
                    {
                        //return true;
                        return $this->category->user_id === Auth::id();
                    }

# GATES AND POLICIES 
      This this as routes and controllers
      
    AUTHORIZATION 

# TYPE OF PERMISSIONS 
    1: Simple  / Global (most applicable)

    Gates
        Like Routes
        Simple and closure based .

    Characteristics
        Define in service provider
        Simple closure functions
        Most applicable to global actions 
        Can work with models too.

    Best for
        Can access admin dashboard ?
        Can upload files ? 
        Has beta features access ?

    2: Model-specific (Tied to resources)

    Policies
        Like Controllers
        class-based and organized.

    Characteristics
        Separated class files
        Grouped authorization logic
        Recommended for models
        Handle model instances

    Best for
        Can edit THIS post  ?
        Can delete THIS category ?
        Can view THIS task ?

    Gate Definition:
        Gate::define('access-admin',fn($user) => $user->is_admin);

    Usage:
        Gate::allows('acces-admin')
        Gate::authorize('acces-admin')

    Policy Class:

        class CategoryPolicy {
        
        public function delete(Category $category)
            {
                return $user->id === $category->user_id;
            }
        }
    Usage :
        $user->can('delete', $category)
        @can('delete', $category)
        

# GENERATE POLICY
    php artisan make:policy CategoryPolicy --model=Category

    Logic
         public function view(User $user, Category $category): bool
            {
                return $user->id === $category->user_id;
            }

         2: 
             public function view(User $user, Category $category): bool
            {
                return $user->is($category->user);
            }

         3:
             public function view(User $user, Category $category): bool
                {
                    returnc$category->user()->is($user);
                }

# CAN OR NOT CAN
    Apply in the controller level .
         public function edit(Category $category)
            {
                if (Auth::user()->cannot('view', $category)){
                    abort(403);
                }
                return view('admin.pages.categories.edit', compact('category'));
            }

        public function edit(Category $category)
        {
            if (\Auth::user()->cannot('manage', $category)){
                abort(403);
            }
            return view('admin.pages.categories.edit', compact('category'));
        }

    Apply this in middlware or the blade as well / route level
        1:
        
        Route::middleware(['auth' ,'verified', 'can:manage,category'])->group(function () {
        
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
            Route::resource('/categories', CategoryController::class)->except(['show']);
        
            Route::redirect('/' , '/dashboard');
        });

        2:

        Route::middleware(['auth' ,'verified'])->group(function () {
    
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
            Route::resource('/categories', CategoryController::class)
                ->except(['show'])
                ->middlewareFor(['edit' ,'update' ,'destroy'], 'can:manage,category');
        
            Route::redirect('/' , '/dashboard');
        });

    Apply via form request as well
            class UpdateCategoryRequest extends FormRequest
            {
                /**
                * Determine if the user is authorized to make this request.
                */
            public function authorize(): bool
            {
            return \Auth::user()->can('manage', $this->category);
            }

# API RESOURCES 
    We're sending more data in the frontend which we dont need , where the API Comes in
           public function index(Request $request)
            {
                $user = $request->user();
        
                $categories = $user->categories()->latest()->paginate();
        
                return view('admin.pages.categories.index', compact('categories'));
            }


    Return json response like this is not got , as we say we dont want to return  ID
           public function index(Request $request)
            {
                $user = $request->user();
        
                $categories = $user->categories()->latest()->paginate();
        
                return response()->json(compact('categories'));
        
               // return view('admin.pages.categories.index', compact('categories'));
            }
    We want the uuid , there more column we dont want to expose to api or front want .
        Two options
            Pass the hidden attribute via to the model like 
                protected $hidden = ['id'];

             public function index(Request $request)
            {
                $user = $request->user();
        
                $categories = $user->categories()->latest()->paginate();
        
                return $categories->toArray();
            }

            public function index(Request $request)
            {
                $user = $request->user();
        
                $categories = $user->categories()->latest()->get();
        
                return $categories->first();
            }

        TRANSFORMATION LAYERS
         DTO , View model Pattern , or API RESOURCES

    Transform you model into specific layer 

# CREATE A RESOURCE
    php artisan make:resource API/CategoryResource

        public function toArray(Request $request): array
            {
                return [
                    'id'            => $this->uuid,
                    'name'          => $this->name,
                    'created_at'    => $this->created_at?->format('M d, Y g:i A'),
                    'updated_at'    => $this->created_at?->format('M d, Y g:i A'),
                ];
            }

# MULTIPLE WAY TO SHOW THE RESOURCE
    1:
           public function index(Request $request)
            {
                $user = $request->user();
        
                $categories = $user->categories()->latest()->paginate();
        
                return new  CategoryResource($categories->first());
            }

    MIXING DOC BLOCK PHP
        
           /**
            * @mixin \App\Models\Category
            */

# RESOURCE COLLECTION
        php artisan make:resource API/CategoryCollection

    These below you can pass into the model itseld
    
    #[UseResource()]
    #[UseResourceCollection()]






















        kuombea ndoa ya Boaz, Sebastian @jackline Mziray 
        WAGONJWA
        john dotto
        Fiona
        Nuru
        Paskalina
        Ailisie
        Angel
        Ndege 

        3. Wanaohitaji ndoa @Ana Paul 
        4. @Fabrice apate kazi
        5. SILENT PRAYERS 
    
        Vivia - hormone inbalance
        Anamshukru Mungu , afya ya si nzuri, pua na pain
        Tuombee familia ya mtoto wake ,  hawendi kanisa . 

            @Bernard Chisumo +255 748066054 get me later





        
