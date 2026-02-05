# Task Manager
    ./vendor/bin/sail up -d

# Migration Setting
    ./vendor/bin/sail shell
    php artisan make:model Task -m
    php artisan make:model Category -m
    php artisan migrate
    php artisan schema:dump --prune

# MODEL
    HasOne - BelongsTo (1-1)
    HasMany - BelongsTo (1:*)

    DAISTANCE RELATIONSHIP
    HasOneThrough
    HasManyThrough

     BelongsToMany - BelongsToMany - (* - *) 

    Polymorphic relation


        composer require --dev barryvdh/laravel-ide-helper
        php artisan ide-helper:generate
            id generate - facades

       To add PHP DOC automatically to our models 
            php artisan ide-helper:models -RW

# AUTHENTICATED  OVERVIEW
        https://laravel.com/docs/12.x/authentication
    We need the authenticated to create task and category

    Have some starter kit
        React Starter Kit
        Vue Starter Kit
        Livewire Starter Kit

    Bring from the scratch
        "From Scratch" != From Scratch
        "From Scratch" Within Laravel

    Laravel authentication system is built on several core concept
        Guards : Determine how users are authentocated for each request .
        Providers : define  how users are retrived from your persistence storage .
        Middleware : Acts as filters that can inspect and modify the requests before the reach your controllers
        
        FIND:  config/auth.php
        FIND:  config/session.php

    STEP 1 
        - Work on our route 

            GET  login /login
            POST  /login
            GET   /register
            POST  /register
        Add the middlware
            Route::middleware('guest')->group(function () {});



        /**An Authenticated user */
            Route::middleware('guest')->group(function () {
            
                Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
                Route::post('/login', [AuthController::class, 'login'])->name('login');
            
                Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
                Route::post('/register',[AuthController::class, 'register'])->name('register.post');
            });
            
            Route::middleware('auth')->group(function () {
            Route::post('/logout',     [AuthController::class, 'showLogin'])->name('logout');
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
            });

        Generate authcontroller 
            php artisan make:controller Auth/AuthController

        Generate DashController
            php artisan make:controller  Admin/DashController

    BLADE COMPONENTS 
        Anonymous Components
            php artisan make:component GuestLayout --view  
            php artisan make:component AppLayout --view  

        REFERENCE THEM
            <x-app-layout>....</x-app-layout>
            <x-guest-layout>....</x-guets-layout>


        BUILD A UI
            https://github.com/laravel/breeze/tree/2.x/stubs/default/resources/views/layouts

        npm install -D @tailwindcss/forms
        npm install run dev
        resources/css/app.css

            @plugin "@tailwindcss/forms";
        Validation the input in login method 
        curl -X POST http://daily-task-tracker.test/login -H "X-Requested-With" -i

                public function login(Request $request)
                {
                    $request->validate(
                        [
                            'email'     =>      ['required', 'email'],
                            'password'  =>      ['required'],
                        ],
                        [
                            'email.required'  =>  'Please enter your email address',
                            'email.email'     =>  'Please enter a valid email address',
                            'password.required' =>  'Please enter your password',
                        ]
                    );
                    
                    $validator = \Validator::make($request->all(),  [
                        'email'     =>      ['required', 'email'],
                        'password'  =>      ['required'],
                    ],
                        [
                            'email.required'  =>  'Please enter your email address',
                            'email.email'     =>  'Please enter a valid email address',
                            'password.required' =>  'Please enter your password',
                        ]);
                }

            public function login(Request $request)
                {
                    
                    $validator = \Validator::make($request->all(),  [
                        'email'     =>      ['required', 'email'],
                        'password'  =>      ['required'],
                    ],
                        [
                            'email.required'  =>  'Please enter your email address',
                            'email.email'     =>  'Please enter a valid email address',
                            'password.required' =>  'Please enter your password',
                        ]);
            
                    $validator->validate()
                }


            public function login(Request $request)
            {
                
        
                $validator = \Validator::make($request->all(),  [
                    'email'     =>      ['required', 'email'],
                    'password'  =>      ['required'],
                ],
                    [
                        'email.required'  =>  'Please enter your email address',
                        'email.email'     =>  'Please enter a valid email address',
                        'password.required' =>  'Please enter your password',
                    ]);
        
                try {
                    $validator->validate();
                }catch (\Exception $exception){
                    dd($exception);
                }
            }

        Form request class
        SAEPARATE OF CONCERN

            @if(old())
                @dd(old())
            @endif

# RATE LIMITING
        https://github.com/laravel/docs/blob/12.x/database.md
        CRUCIAL FOR SECURITY
         https://laravel.com/docs/12.x/rate-limiting#main-content
         https://laravel.com/docs/12.x/routing#rate-limiting
         https://github.com/laravel/docs/blob/12.x/eloquent-collections.md
         https://github.com/laravel/docs/blob/12.x/authorization.md

             STEP 1 
         $throttleKey = strtolower($request->input('email')) . '|' . $request->ip();

        if (\RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Too many login attempts. Please try again in 5 minutes.',
            ]);
        }

             STEP 2

             /*Rate limiting*/

        $ipThrottleKey      = 'login:' . $request->ip();
        $emailThrottleKey   = 'login:' . $request->input('email');

        if (\RateLimiter::tooManyAttempts($ipThrottleKey ,  100)) {
            throw ValidationException::withMessages([
                'email' => 'Too many login attempts. Please try again in 5 minutes.',
            ]);
        }

        if (\RateLimiter::tooManyAttempts($emailThrottleKey ,  5)) {
            throw ValidationException::withMessages([
                'email' => 'Too many login attempts. Please try again in 5 minutes.',
            ]);
        }

        /*Authentication Logic*/
        if (Auth::attempt($request->only('email' , 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();

            \RateLimiter::clear($ipThrottleKey);
            \RateLimiter::clear($emailThrottleKey);

            return redirect()->intended(route('dashboard', absolute: false));
        }

        \RateLimiter::hit($ipThrottleKey);
        \RateLimiter::hit($emailThrottleKey);

        throw ValidationException::withMessages([
            'email' => 'The provided credentials do not match our records',
        ]);

        //return back()->withErrors(['email' => 'The provided credentials do not match our records.',])->onlyInput('email');

    We need to move in app service provider .
                  public function boot(): void
                    {
                        \RateLimiter::for('login', function (Request $request) {
                            return [
                               Limit::perMinute(100)->by($request->ip()),
                               Limit::perMinute(100)->by($request->input('email')),
                            ];
                        });
                    }

    Add the throttle in web route 

            Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post')
        ->middleware('throttle:login');


        public function boot(): void
        {
            RateLimiter::for('login', function (Request $request) {
                return [
                   Limit::perMinute(100)->by($request->ip())->response(function(){
                       return back()->withErrors(
                           ['email' => 'Too many login attempts. Please try again in 5 minutes.']
                       );
                   }),
    
                    Limit::perMinute(5)->by($request->input('email'))->response(function(){
                        return back()->withErrors(
                            ['email' => 'Too many login attempts. Please try again in 5 minutes.']
                        );
                    }),
                ];
            });
        }


    step 3:
                  public function boot(): void
                    {
                        RateLimiter::for('login', function (Request $request) {
                            return [
                               Limit::perMinute(100)->by($request->ip())->response(
                                   function(){
                                       throw ValidationException::withMessages(
                                           [
                                            'email' =>'Too many login attempts. Please try again.',
                                           ]
                                       );
                               }),
                
                                Limit::perMinute(5)->by($request->input('email'))->response(
                                    function(){
                                    throw ValidationException::withMessages(
                                        [
                                            'email' =>'Too many login attempts. Please try again.',
                                         ]
                                    );
                                }),
                            ];
                        });
                    }

        SMART WAY
                    public function boot(): void
                        {
                            $loginRateLimitResponse =  function(){
                                throw ValidationException::withMessages(
                                    [
                                        'email' =>'Too many login attempts. Please try again.',
                                    ]
                                );
                            };
                    
                            RateLimiter::for('login', function (Request $request) use ($loginRateLimitResponse) {
                                return [
                                   Limit::perMinute(100)->by($request->ip())->response($loginRateLimitResponse),
                    
                                    Limit::perMinute(5)->by($request->input('email'))->response($loginRateLimitResponse),
                                ];
                            });
                        }

        BETTER WAY TO SHOW THE JSON IS TO USE HYBRID APPROACH
             public function boot(): void
                {
                    $loginRateLimitResponse =  function(Request $request){
            
                        if ($request->expectsJson()){
                            return response()->json(
                                [
                                    'message' => 'Too many login attempts. Please try again.'
                                ],429
                            );
                        }
            
                        return back()->withErrors(
                            [
                                'email' =>'Too many login attempts. Please try again.',
                            ]
                        )->withInput($request->except('password'));
                    };
            
                    RateLimiter::for('login', function (Request $request) use ($loginRateLimitResponse) {
                        return [
                           Limit::perMinute(100)->by($request->ip())->response($loginRateLimitResponse),
            
                            Limit::perMinute(5)->by($request->input('email'))->response($loginRateLimitResponse),
                        ];
                    });
                }

        TO DO THE SAME THING IN CONTROLLER AS WELL
            
## SECURITY  BEFORE CREATING THE REGISTRATION SYSTEM IN AUTHENTICATION SYSTEM - TIMING ATTACKS
        - user privancy and security 

        if (Auth::attempt($request->only('email' , 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard', absolute: false));
        }

## REGISTER REQUEST
    php artisan make:request RegisterRequest 
             return [
            'name'      => ['required' , 'string' , 'max:255'],
            'email'     => ['required' , 'string' , 'email' , 'max:255', 'unique:users,email'],
            'password'  => ['required' ,  'string', 'confirmed', Password::min(8)->mixedCase()->uncompromised()->letters()->numbers()->symbols()],
            ];
        }

        Second Option
                 public function rules(): array
                    {
                        return [
                            'name'      => ['required' , 'string' , 'max:255'],
                            'email'     => ['required' , 'string' , 'email' , 'max:255', 'unique:users,email'],
                            'password'  => ['required' ,  'string', 'confirmed', Password::defaults()],
                        ];
                    }

        call in service app provider
            public function rules(): array
                {
                    return [
                        'name'      => ['required' , 'string' , 'max:255'],
                        'email'     => ['required' , 'string' , 'email' , 'max:255', 'unique:users,email'],
                        'password'  => ['required' ,  'string', 'confirmed', Password::defaults()],
                    ];
                }

        app/Providers/AppServiceProvider.php

            public function boot(): void
                {
                    $loginRateLimitResponse =  function(Request $request){
            
                        if ($request->expectsJson()){
                            return response()->json(
                                [
                                    'message' => 'Too many login attempts. Please try again.'
                                ],429
                            );
                        }
            
                        return back()
                            ->withErrors(['email' =>'Too many login attempts. Please try again.',])
                            ->withInput($request->except('password'));
                    };
            
                    RateLimiter::for('login', function (Request $request) use ($loginRateLimitResponse) {
                        return [
                           Limit::perMinute(100)->by($request->ip())->response($loginRateLimitResponse),
            
                            Limit::perMinute(5)->by($request->input('email'))->response($loginRateLimitResponse),
                        ];
                    });
            
                    Password::defaults(function () {
                        if ($this->app->isLocal()) {
                            return  Password::min(8);
                        }
                        //production
                        return Password::min(8
                        )->mixedCase()
                            ->uncompromised()
                            ->letters()
                            ->numbers()
                            ->symbols();
                    });
                }
                        

# LOGIC TO STORE THE REGISTER 
        Dont trust the request when the user submit the request

        $validated = $request->validated();
        $validated = $request->all(); not goot

#   MASS ASSIGMENT PROTECTION
        $FILLABLE
        $GUARD

# EVENTS AND LISTENERS
        https://github.com/laravel/docs/blob/12.x/events.md
        
    Think event as annoucement in school , new student has been regoster in school (EVENT)
    Main Office , Cafeteri , facilities , IT department  (LIsterner|)

     event(new Registered($user));

# NOTIFICATIONS mihhpC2mwyVUECj
    https://github.com/laravel/docs/blob/12.x/notifications.md

    User has to verify an email once he/she has registered .
            Route::get('/email/verify', [EmailVerificationController::class, 'index'])->name('verification.notice');

    Create controller EmailVerificationController
    Create the view ,copy the template from laravel breeze
    Add the web route 
         Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware('signed')
        ->name('verification.verify');

    - Write the logic in EmailVerificationController 
    - Use app from breeze in app.blade.php
    - Install alpinejs
         npm install alpinejs -D
    - register the alpinejs
        resources/js/bootstrap.js
            import axios from 'axios';
            import Alpine from "alpinejs";
            
            window.axios = axios;
            window.Alpine =Alpine;
            
            window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
            
            Alpine.start();

    - Add the logic in AuthController

    - User will be verified in database .

# RESENDING FEATURE , USER NEED TO REQUEST A NEW VERIFCATION EMAIL
    resources/views/auth/verify-email.blade.php
        Add the form
    Add the url verification-notification
         Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
        ->middleware(['auth', 'throttle:6,1'])
        ->name('verification.send');
    Add the logic into EmailVerificationController resend METHOD

# LOGOUT 
    clear the user information  from authentication session .
    we generate the crsf token 
    Its the POST request and not GET
    remove the information of the user from authentication 
    regenerate the crst token

# PASSWORD RESET FUNCTIONALITY
    password facades
    password blocker system
    Add web route in guest middleware 

    Generate controller 
        php artisan make:controller Auth/PasswordResetController
    Request 
        php artisan make:request PasswordResetRequest
    In controller we can get the email by two options
         1: $email = $request->validated()['email'];
         2:  $email = $request->string('email');
    Send email
        Password::sendResetLink(['email' => $email]);
    Add another route to regenerate the token
    Add the logic to ResetPasswoord 
    create the form request
    Find PasswordBroker
    Find DatabaseTokenRepository
    Find Timebox

# RATE REMITING IN PASSWORD RESET 
    -THROTTLE   AppService Provider 
          RateLimiter::for('password-rest', function (Request $request)  {
            return [
                Limit::perHour(10)->by($request->ip()),

                Limit::perHour(3)->by($request->input('email')),
            ];
        });


        RateLimiter::for('password-reset-request', function (Request $request)  {
            return [
                Limit::perHour(10)->by($request->ip()),

                Limit::perHour(3)->by($request->input('email')),
            ];
        });

        RateLimiter::for('password-reset', function (Request $request)  {
            return [
                Limit::perHour(5)->by($request->ip()),

                Limit::perHour(3)->by($request->input('email')),
            ];
        });

    Add the throttle in the routes as well
        ->name('throttle.password-reset-request') when the user request to get the password link by entering the password
           ->middleware('throttle:password-reset') resubmitting the form and get a new password 

# AUTH CLEAR ARTISAN COMMAND
        php artisan auth:clear-resets
        This command can be added into schedule instead of running manually:
            Open console.php add 
                Schedule::command('auth:clear-resets')->daily();

# PASSWORD RESET POISONING
    Preventing attackecker from malicious 
    Trust auth middlware 
        app.php

        ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustHosts(
            at : ['yourdomain.com' , 'www.yourdomain.com' , 'staging.yourdomain.com'],
        );





        📌 TIMESTAMPS
        00:00:00 - Intro & Project Review
        00:06:48 - Planning & Diagrams
        00:28:26 - Project & Environment Setup
        00:52:52 - Implementing Models
        01:04:40 - Authentication Overview
        01:15:38 - Auth Implementation Setup
        01:19:44 - Blade Components & CSRF
        01:44:24 - Implement & Validate Login
        02:06:13 - Form Requests
        02:11:42 - Rate Limiting
        02:31:33 - Timing Attacks
        02:34:57 - Implement User Registration
        02:46:12 - Events, Email Verification, & Notifications
        03:12:06 - Logout
        03:16:06 - Password Reset
        03:55:51 - Password Reset Poisoning
































    STEP 1 
    STEP 1 
    STEP 1 
    STEP 1 

















































