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
    It allow us to run the commanc in schedule 
    We can create our own command 
    Run schedule , generate recurring taks, manipulted data 
         $validData['is_recurring'] = $request->boolean('is_recurring');
    Prototype /MVP
        Mixed semantics
        No relationship tracking
        Limited flexibility
        Reporting and UI challenges


    Introduce the new table called Recurring Task 
        php artisan make:model RecurringTask -m

        uuid
        user_id
        category_id
        title
        description
        frequency
        frequency_config
        start_date
        end_date
        created_at
        updated_at
        deleted_at

    php artisan make:migration add_recurring_task_id_to_tasks_table

# DROP THE COLUMN
     * @property bool $is_recurring FROM to 
     @property bool $recurring_task_id in Task Model

# ADD RELATIONSHI TO TASK 
        public function recurringTask(): BelongsTo
            {
                return $this->belongsTo(RecurringTask::class);
            }

        php artisan make:command GenerateRecurringTask

# local scope and global scope 
    class based or anonyoous

         protected static function booted()
            {
                static::addGlobalScope('active', function (Builder $builder) {
                    
                });
            }

    Local
         #[Scope]
            protected function active(Builder $query , Carbon $date):void
            {
                $query->where(fn(Builder $query) => $query->whereNull('start_date')->orWhere('start_date', '<=', $date))
                ->where(fn(Builder $query) => $query->whereNull('end_date')->orWhere('end_date', '>=', $date));
            }

    Booted method - lifecycle - model 
            App\Models\RecurringTask::create(['title'=>'test', 'description'=>'test','frequency'=>'daily','user_id'=>'1',
            'category_id' => '3'])

    php artisan make:migration change_task_date_to_date_type

# ASSUMING U HAVE MORE THAN 100 ,
      $recurringTasks = RecurringTask::query()
               ->where(fn(Builder $query) => $query->whereNull('start_date')->orWhere('start_date', '<=', $targetDate))
               ->where(fn(Builder $query) => $query->whereNull('end_date')->orWhere('end_date', '>=', $targetDate))
                ->get(); 
      get() method will load 

        recurringTasks = RecurringTask::query()
               ->where(fn(Builder $query) => $query->whereNull('start_date')->orWhere('start_date', '<=', $targetDate))
               ->where(fn(Builder $query) => $query->whereNull('end_date')->orWhere('end_date', '>=', $targetDate))
                ->chunk(250,  func);

# PREVIOOUS CODE
                   public function handle()
    {
        //1: Determine which date we're generating the tasks for (default it to today }
            $targetDate = today();

        //1: Find all recurring task templates that are within their date and are no not marked as soft deleted
            $recurringTasks = RecurringTask::query()
               ->where(fn(Builder $query) => $query->whereNull('start_date')->orWhere('start_date', '<=', $targetDate))
               ->where(fn(Builder $query) => $query->whereNull('end_date')->orWhere('end_date', '>=', $targetDate))
                ->get();

            if ($recurringTasks->isEmpty()) {
                $this->info("No active recurring tasks found");

                return self::FAILURE;
            }

            $this->info('Processing ' ,$recurringTasks->count() . ' recurring tasks templates .....');

            $created = 0 ;
            $skipped = 0 ;

        foreach ($recurringTasks as $recurringTask) {
        // For each recurring template, check if we should generate a task for this date based on frequency rules
            if(! $this->isRecurringTaskDue($recurringTask , $targetDate)){
                $skipped++;

                continue;
            }
            // Verify we haven't already generated this task to prevent duplicates
            $exists = Task::query()->where('recurring_task_id', $recurringTask->id)
                    ->whereDate('task_date', $targetDate)
                    ->exists();

            if ($exists) {
                $skipped++;


                continue;
            }

            //Create tha task instance
            Task::create([
                'user_id' => $recurringTask->user_id,
                'category_id' => $recurringTask->category_id,
                'title' => $recurringTask->title,
                'description' => $recurringTask->description,
                'recurring_task_id' => $recurringTask->id,
                'task_date' => $targetDate
            ]);

            $created++;
        }
        //Check if any recurring tasks have passed their end date and soft delete them
        $expired = RecurringTask::query()->whereNotNull('end_date')->Where('end_date', '<', $targetDate)->delete();

        //Output feedback so we know what happeend

        $this->info('Created' .  $created  . '  recurring tasks');

        if ($skipped > 0) {
            $this->warn('Skipped' . $skipped . ' recurring tasks');
        }

        if ($expired > 0) {
            $this->info('Archived' . $expired . ' expired  recurring tasks');
        }

        $this->newLine();

        return self::SUCCESS;
    }

# OPTIONS 1
        public function handle()
    {
        //1: Determine which date we're generating the tasks for (default it to today }
            $targetDate = today();

        //1: Find all recurring task templates that are within their date and are no not marked as soft deleted
            $recurringTasks = RecurringTask::query()
               ->where(fn(Builder $query) => $query->whereNull('start_date')->orWhere('start_date', '<=', $targetDate))
               ->where(fn(Builder $query) => $query->whereNull('end_date')->orWhere('end_date', '>=', $targetDate))
                ->chunkById(250, function ($recurringTasks){
                    dd($recurringTasks);
                });

            if ($recurringTasks->isEmpty()) {
                $this->info("No active recurring tasks found");

                return self::FAILURE;
            }

            $this->info('Processing ' ,$recurringTasks->count() . ' recurring tasks templates .....');

            $created = 0 ;
            $skipped = 0 ;

        foreach ($recurringTasks as $recurringTask) {
        // For each recurring template, check if we should generate a task for this date based on frequency rules
            if(! $this->isRecurringTaskDue($recurringTask , $targetDate)){
                $skipped++;

                continue;
            }
            // Verify we haven't already generated this task to prevent duplicates
            $exists = Task::query()->where('recurring_task_id', $recurringTask->id)
                    ->whereDate('task_date', $targetDate)
                    ->exists();

            if ($exists) {
                $skipped++;


                continue;
            }

            //Create tha task instance
            Task::create([
                'user_id' => $recurringTask->user_id,
                'category_id' => $recurringTask->category_id,
                'title' => $recurringTask->title,
                'description' => $recurringTask->description,
                'recurring_task_id' => $recurringTask->id,
                'task_date' => $targetDate
            ]);

            $created++;
        }
        //Check if any recurring tasks have passed their end date and soft delete them
        $expired = RecurringTask::query()->whereNotNull('end_date')->Where('end_date', '<', $targetDate)->delete();

        //Output feedback so we know what happeend

        $this->info('Created' .  $created  . '  recurring tasks');

        if ($skipped > 0) {
            $this->warn('Skipped' . $skipped . ' recurring tasks');
        }

        if ($expired > 0) {
            $this->info('Archived' . $expired . ' expired  recurring tasks');
        }

        $this->newLine();

        return self::SUCCESS;
    }

# OPTIONS 2 BY LAZY LOADING
        public function handle()
    {
        //1: Determine which date we're generating the tasks for (default it to today }
            $targetDate = today();

        //1: Find all recurring task templates that are within their date and are no not marked as soft deleted
            $recurringTasks = RecurringTask::query()
               ->where(fn(Builder $query) => $query->whereNull('start_date')->orWhere('start_date', '<=', $targetDate))
               ->where(fn(Builder $query) => $query->whereNull('end_date')->orWhere('end_date', '>=', $targetDate))
                ->lazyById(250);

            if ($recurringTasks->isEmpty()) {
                $this->info("No active recurring tasks found");

                return self::FAILURE;
            }

            $this->info('Processing ' ,$recurringTasks->count() . ' recurring tasks templates .....');

            $created = 0 ;
            $skipped = 0 ;

        foreach ($recurringTasks as $recurringTask) {
        // For each recurring template, check if we should generate a task for this date based on frequency rules
            if(! $this->isRecurringTaskDue($recurringTask , $targetDate)){
                $skipped++;

                continue;
            }
            // Verify we haven't already generated this task to prevent duplicates
            $exists = Task::query()->where('recurring_task_id', $recurringTask->id)
                    ->whereDate('task_date', $targetDate)
                    ->exists();

            if ($exists) {
                $skipped++;


                continue;
            }

            //Create tha task instance
            Task::create([
                'user_id' => $recurringTask->user_id,
                'category_id' => $recurringTask->category_id,
                'title' => $recurringTask->title,
                'description' => $recurringTask->description,
                'recurring_task_id' => $recurringTask->id,
                'task_date' => $targetDate
            ]);

            $created++;
        }
        //Check if any recurring tasks have passed their end date and soft delete them
        $expired = RecurringTask::query()->whereNotNull('end_date')->Where('end_date', '<', $targetDate)->delete();

        //Output feedback so we know what happeend

        $this->info('Created ' .  $created  . ' recurring tasks');

        if ($skipped > 0) {
            $this->warn('Skipped ' . $skipped . ' recurring tasks');
        }

        if ($expired > 0) {
            $this->info('Archived ' . $expired . ' expired  recurring tasks');
        }

        $this->newLine();

        return self::SUCCESS;
    }
# OPTIONS 3 BY CURSOR

         public function handle()
    {
        //1: Determine which date we're generating the tasks for (default it to today }
            $targetDate = today();

        //1: Find all recurring task templates that are within their date and are no not marked as soft deleted
            $recurringTasks = RecurringTask::query()
               ->where(fn(Builder $query) => $query->whereNull('start_date')->orWhere('start_date', '<=', $targetDate))
               ->where(fn(Builder $query) => $query->whereNull('end_date')->orWhere('end_date', '>=', $targetDate))
                ->cursor();

            if ($recurringTasks->isEmpty()) {
                $this->info("No active recurring tasks found");

                return self::FAILURE;
            }

            $this->info('Processing ' ,$recurringTasks->count() . ' recurring tasks templates .....');

            $created = 0 ;
            $skipped = 0 ;

        foreach ($recurringTasks as $recurringTask) {
        // For each recurring template, check if we should generate a task for this date based on frequency rules
            if(! $this->isRecurringTaskDue($recurringTask , $targetDate)){
                $skipped++;

                continue;
            }
            // Verify we haven't already generated this task to prevent duplicates
            $exists = Task::query()->where('recurring_task_id', $recurringTask->id)
                    ->whereDate('task_date', $targetDate)
                    ->exists();

            if ($exists) {
                $skipped++;


                continue;
            }

            //Create tha task instance
            Task::create([
                'user_id' => $recurringTask->user_id,
                'category_id' => $recurringTask->category_id,
                'title' => $recurringTask->title,
                'description' => $recurringTask->description,
                'recurring_task_id' => $recurringTask->id,
                'task_date' => $targetDate
            ]);

            $created++;
        }
        //Check if any recurring tasks have passed their end date and soft delete them
        $expired = RecurringTask::query()->whereNotNull('end_date')->Where('end_date', '<', $targetDate)->delete();

        //Output feedback so we know what happeend

        $this->info('Created ' .  $created  . ' recurring tasks');

        if ($skipped > 0) {
            $this->warn('Skipped ' . $skipped . ' recurring tasks');
        }

        if ($expired > 0) {
            $this->info('Archived ' . $expired . ' expired  recurring tasks');
        }

        $this->newLine();

        return self::SUCCESS;
    }

# RECOMMENDED WAY 
      public function handle()
    {
        //1: Determine which date we're generating the tasks for (default it to today }
            $targetDate = today();

        //1: Find all recurring task templates that are within their date and are no not marked as soft deleted
            $recurringTasks = RecurringTask::query()
               ->where(fn(Builder $query) => $query->whereNull('start_date')->orWhere('start_date', '<=', $targetDate))
               ->where(fn(Builder $query) => $query->whereNull('end_date')->orWhere('end_date', '>=', $targetDate))
                ->chunkById(250);

            if ($recurringTasks->isEmpty()) {
                $this->info("No active recurring tasks found");

                return self::FAILURE;
            }

            $this->info('Processing ' ,$recurringTasks->count() . ' recurring tasks templates .....');

            $created = 0 ;
            $skipped = 0 ;

        foreach ($recurringTasks as $recurringTask) {
        // For each recurring template, check if we should generate a task for this date based on frequency rules
            if(! $this->isRecurringTaskDue($recurringTask , $targetDate)){
                $skipped++;

                continue;
            }
            // Verify we haven't already generated this task to prevent duplicates
            $exists = Task::query()
                ->where('recurring_task_id', $recurringTask->id)
                ->whereDate('task_date', $targetDate)
                ->exists();

            if ($exists) {
                $skipped++;


                continue;
            }

            //Create tha task instance
            Task::create([
                'user_id'           => $recurringTask->user_id,
                'category_id'       => $recurringTask->category_id,
                'title'             => $recurringTask->title,
                'description'       => $recurringTask->description,
                'recurring_task_id' => $recurringTask->id,
                'task_date'         => $targetDate
            ]);

            $created++;
        }
        //Check if any recurring tasks have passed their end date and soft delete them
        $expired = RecurringTask::query()->whereNotNull('end_date')->Where('end_date', '<', $targetDate)->delete();

        //Output feedback so we know what happeend

        $this->info('Created ' .  $created  . ' recurring tasks');

        if ($skipped > 0) {
            $this->warn('Skipped ' . $skipped . ' recurring tasks');
        }

        if ($expired > 0) {
            $this->info('Archived ' . $expired . ' expired  recurring tasks');
        }

        $this->newLine();

        return self::SUCCESS;
    }

# NEW VERSION
     public function handle()
    {
        //1: Determine which date we're generating the tasks for (default it to today }
        $targetDate = today();

        //1: Find all recurring task templates that are within their date and are no not marked as soft deleted
        $recurringTaskQuery = RecurringTask::query()
            ->where(fn(Builder $query) => $query->whereNull('start_date')->orWhere('start_date', '<=', $targetDate))
            ->where(fn(Builder $query) => $query->whereNull('end_date')->orWhere('end_date', '>=', $targetDate))
            ->whereDoesntHave('tasks',fn($q) => $q->whereDate('task_date', $targetDate));

        $totalRecurringTasks = $recurringTaskQuery->count();

        if (! $totalRecurringTasks) {
            $this->info("No active recurring tasks found");

            return self::FAILURE;
        }

        $this->info('Processing ', $totalRecurringTasks . ' recurring tasks templates.....');


        $created = 0;
        $skipped = 0;


        $recurringTaskQuery->chunkById(
            250,
            function (Collection $recurringTasks) use ($targetDate, &$skipped, &$created) {
                try {
                    $insertTaskBatch = [];

                    foreach ($recurringTasks as $recurringTask) {
                        try {
                            // For each recurring template, check if we should generate a task for this date based on frequency rules
                            if (! $this->isRecurringTaskDue($recurringTask, $targetDate)) {
                                $skipped++;

                                continue;
                            }

                            $now = new \DateTime();
                            //Create tha task instance
                            $insertTaskBatch[] =[
                                'uuid' => (string) Str::uuid7(),
                                'user_id' => $recurringTask->user_id,
                                'category_id' => $recurringTask->category_id,
                                'title' => $recurringTask->title,
                                'description' => $recurringTask->description,
                                'recurring_task_id' => $recurringTask->id,
                                'task_date' => $targetDate,
                                'created_at' =>$now,
                                'updated_at' =>$now,
                            ];
                        }catch (\Exception $exception){
                            report($exception);
                        }

                    }

                    if ($insertTaskBatch){
                        Task::insert($insertTaskBatch);

                        $created += count($insertTaskBatch);
                    }
                }catch (\Exception $exception){
                    report($exception);
                }
        });


        //Check if any recurring tasks have passed their end date and soft delete them
        $expired = RecurringTask::query()->whereNotNull('end_date')->Where('end_date', '<', $targetDate)->delete();

        //Output feedback so we know what happeend

        $this->info('Created ' . $created . ' recurring tasks');

        if ($skipped > 0) {
            $this->warn('Skipped ' . $skipped . ' recurring tasks');
        }

        if ($expired > 0) {
            $this->info('Archived ' . $expired . ' expired  recurring tasks');
        }

        $this->newLine();

        return self::SUCCESS;
    }

# CREATE THE ARCHIVE COMMAND TO MAKE THE APPLICATION FLEXIBLE
    php artisan make:command ArchieveExpiredRecurringTask

# SCHEDULE RUN
    php artisan schedule:run

    routes/console.php
        Schedule::command('auth:clear-resets')->daily();
        Schedule::command('app:generate-recurring-task')
        ->everyMinute()
        ->runInBackground()
        ->appendOutputTo(storage_path('logs/recurring-cron.log'));
        Schedule::command('app:archive-expired-recurring-task')->daily();


# SCHEDULE WORK
    php artisan schedule:work

#  DB FACTORIES AND SEEDERS
    This factories as blueprints for creating fake model instances and seeder as the scripts that use those factories to populate
        your database.
    Model factories are classess that define how to generate fake instances of my models . They use the faker library under the hood to 
     generate the realistic fake data .Thing like email , names , date , address 

    - Create a user via tinker
          
    > User::factory()->create();
    > User::factory()->countr(10)->create();
    > User::factory(10)->create();

    or make()
        User::factory(10)->make();

    Alternative to create user
    
     UserFactory::new()
     UserFactory::new()->create()

# CREATE FACTORY
    php artisan make:factory CategoryFactory --model=Category
        Category::factory()->create() ;
        Category::factory()->create(['name'=>'test', 'user_id'=>1]) 
        
    Pass the reslationship to it .BelongsTo .model passed to
        Category::factory()->for($user)create(['name'=>'test'])   or
        Category::factory()->for(User::find(1))create(['name'=>'test'])   
    To create a new user
        Category::factory()->for(User::factory())create(['name'=>'test']) 

    php artisan make:factory TaskFactory --model=Task
            > Task::factory()->today()->completed()->create();
            > Task::factory()->overdue()->withoutCategory();
            > Task::factory()->overdue()->withoutCategory()->create()
    php artisan make:factory RecurringTaskFactory --model=RecurringTask
            > RecurringTask::factory()->daily()->create()
            > RecurringTask::factory()->weekdays()->create()
            > RecurringTask::factory()->weekdays(['monday', 'wednesday', 'fridaay'])->create();    
            > RecurringTask::factory()->daily()->withEndDate('+6 months')->create();   
            > RecurringTask::factory()->for(User::find(1))->create();  
    Factory is good ,but u need to use Tinker to create each model ,NOT GREAT

# SEEDER
    Run in specific order to pupulatethe data 
    database/seeders/DatabaseSeeder.php
            public function run(): void
            {
                for($i = 0 ; $i < 50 ; $i++){
                    \DB::table('categories')->insert([]);
                    Category::create([
                        'name' => 'Category ' .($i + 1),
                        'user_id' => 1 //User::inRandomOrder()->first()->id,
                    ]);
                }
            }
    Create a delicated class for aeach model /
            php artisan make:seeder UserSeeder
            php artisan make:seeder TaskSeeder
            php artisan make:seeder CategorySeeder
            php artisan make:seeder RecurringTaskSeeder

    Run the code ins seque based on relationship order
                public function run(): void
                {
                    $this->call([
                        UserSeeder::class,
                        CategorySeeder::class,
                        TaskSeeder::class,
                        RecurringTaskSeeder::class,
                    ]);
                }
            php artisan db:seed
            php artisan db:seed --class=TaskSeeder
            php artisan migrate:fresh --seed

    
        

