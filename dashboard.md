# DASHBOARD
    Build a dashboard page with statistic card at the font. Maybe 3-4 stat cards that display overdue tasks ,tasks  that have been completed today, may be total tasks completed today  last 7 days , etc .
    Then below that can show something like any overdue tasks that we haven't completed from yesterday or the day before .If we left some tasks incomplete, maybe we need to show that in some kind of section & highlight it that these are are overdue
    tasks so the user can  complete them . And then on the right side of it , we can show tasks that are tasks that are for today. And if there are no overdue tasks, that section can technically be hidden & we just show the tasks for today .

# DEBUGGING TOOLS
    Optimization and debugging during building an application .
        Laravel Debug bar
        Telescope 
        Clark work
    composer require barryvdh/laravel-debugbar --dev
    php artisan optimize:clear

# AXIOS AND AJAX

# AUTH CONTROLLER 
       Refactoring the code 
            Services
            Action class
        Inject into method or constructor
        
        Facaces vs dependency Injection

           throw ValidationException::withMessages([
            'email' =>'These credentials do not match our records',
        ]);

       YOU CAN CHOOSE BOTH OR ONE OF THESE
        1: ACTION   HANDLE - BUSINESS FLOW
        2: SERVICE  HANDLE - EXTERNAL INTEGRATION EG API , THIRD PART INTEGRATION

    php artisan make:class Actions/Auth/RegisterUser
    php artisan make:class Actions/Category/GetCategories

            public  function execute(User $user) : array
                {
                    return $user->categories()->orderBy('name')->pluck('name')->toArray();
                    //return $user->categories()->orderBy('name')->pluck('name')->get();
                }

            public  function execute(int $userId) : array
            {
                return Category::query()
                    ->where('user_id', $userId)
                    ->orderBy('name')
                    ->pluck('name')
                    ->toArray();
            }

    TALK ABOUT CACHING
                class GetCategories
                    {
                    public  function execute(int $userId) : array
                    {
                    //return $user->categories()->orderBy('name')->pluck('name');
                    //return $user->categories()->orderBy('name')->pluck('name')->get();
                    
                            return Cache::remember('categories.user.' . $userId,  3600 , fn() => Category::query()
                                ->where('user_id', $userId)
                                ->orderBy('name')
                                ->pluck('name')
                                ->toArray());
                        }
                    }

     SERVICE CLASS 
            php artisan make:class Services/CategoryCacheService

    php artisan make:class Actions/Category/CreateCategory
         public  function execute(array $categoryData, User $user)
            {
                $category = new Category();
                $category->user_id = $user->id;
                $category->fill($categoryData);
                
                $category->save();
                
                $request->user()->categories()->create($categoryData);
            }

# MODEL OBSERVER
    There are few ways we can listen that events
        1: Defining customs events in the model and map them to cutoms event we created.
            Then we can have the listener to listen thosse events

              Pass the model life cycle events
        
                   protected $dispatchesEvents = [
                    'created' => \App\Events\CategoryCreated::class,
                    'updated' => \App\Events\CategoryUpdated::class,
                    'deleted' => \App\Events\CategoryDeleted::class,
            ];

        2: By using the closure in the booted method , not well recommended
               protected static function booted()
                    {
                        static self::created(function(Category $category) {});
                    }

        Define the life cycle of the model 
        php artisan make:observer CategoryObserver --model=Category
        
        To listen via the model 
                #[ObservedBy(CategoryObserver::class)]
                class Category extends Model
                {}

        whener the category is created , updated apr deletedd the cach will be clear from observer
        Trigger in models not on query builder or raw quaries .

        In that case , we can get rid of 
            class CreateCategory
                   public  function execute(array $categoryData, User $user) : Category
                    {
                        /** @var Category $category*/
                       return $user->categories()->create($categoryData);
                
                        $this->categoryCacheService->clear($user->id);
                
                       return  $category;
                    }
                }

# CODE QUALITY TOOLKIT
    There are three tools , three layers of quality
    
    Laravel Pint : Build on PHP CS Fixer
        Laravel Code Formatter
        Build on PHP CS Fixer  , Pre-installed with Laravel Zero config needed
         PRESETS: Laravel (default)  PR-12   Symphoby

    PHP STAN    : Static Analysis
        Analyzes my code without running it .
        Finds bugs before your write tests

    RECTOR      : Autimated Refactoring
        Transform your code - upgrades snyanx , applies conventions automatically
            Constructor promotion, match etc
            Apply new Laravel Conversions
            Automate large-scale refactoring
    
        . Enforce consistency as your codebase grows
        . Catch issues in team and AI-generated code
        . Automated what you should't review manually
