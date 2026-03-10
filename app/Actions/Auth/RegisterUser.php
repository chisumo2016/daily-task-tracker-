<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\Hashing\Hasher;
use Illuminate\Contracts\Events\Dispatcher;

readonly class RegisterUser
{
    /**
     * Create a new class instance.
     */
    public function __construct(private readonly Hasher $hasher, private Dispatcher $dispatcher)
    {
        //
    }

    public function handle(array $data) // magical array
    {
        $user = User::create(
            [
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $this->hasher->make($data['password']),
            ]
        );

        // Dispatch  an Event
        $this->dispatcher->dispatch(new Registered($user));
        // event(new Registered($user));

        return $user;
    }
}
