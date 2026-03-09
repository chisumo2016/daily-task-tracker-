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

