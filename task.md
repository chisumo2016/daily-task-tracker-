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
    We need the authenticated to create task and category
