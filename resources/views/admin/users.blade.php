@extends('admin.layout')
@section('admin-content')
<section id="users" class="panel admin-section">
            <h2>User details</h2>
            <p>View and manage administrator accounts.</p>
            <a class="underlined-link" href="{{ route('admin.register') }}">Create admin account</a>
            @foreach($admins as $admin)
                <details class="admin-user" @if($errors->getBag('admin'.$admin->id)->any()) open @endif>
                    <summary><strong>{{ $admin->name }}</strong><span>{{ $admin->email }} @if(auth()->id() === $admin->id) (you) @endif</span></summary>
                    <form method="POST" action="{{ route('admin.users.update', $admin) }}">
                        @csrf @method('PUT')
                        <label for="admin-name-{{ $admin->id }}">Name</label>
                        <input id="admin-name-{{ $admin->id }}" name="name" value="{{ $admin->name }}" required maxlength="255">
                        @if($errors->getBag('admin'.$admin->id)->has('name'))<p class="error">{{ $errors->getBag('admin'.$admin->id)->first('name') }}</p>@endif
                        <label for="admin-email-{{ $admin->id }}">Email address</label>
                        <input id="admin-email-{{ $admin->id }}" type="email" name="email" value="{{ $admin->email }}" required maxlength="255">
                        @if($errors->getBag('admin'.$admin->id)->has('email'))<p class="error">{{ $errors->getBag('admin'.$admin->id)->first('email') }}</p>@endif
                        <label for="admin-password-{{ $admin->id }}">New password <span class="optional">(leave blank to keep current password)</span></label>
                        <input id="admin-password-{{ $admin->id }}" type="password" name="password" minlength="8" autocomplete="new-password">
                        @if($errors->getBag('admin'.$admin->id)->has('password'))<p class="error">{{ $errors->getBag('admin'.$admin->id)->first('password') }}</p>@endif
                        <label for="admin-confirm-{{ $admin->id }}">Confirm new password</label>
                        <input id="admin-confirm-{{ $admin->id }}" type="password" name="password_confirmation" autocomplete="new-password">
                        <button class="button button-dark" type="submit">Save changes</button>
                    </form>
                    @if(auth()->id() !== $admin->id)
                        <form method="POST" action="{{ route('admin.users.destroy', $admin) }}" onsubmit="return confirm('Remove this admin account?')">
                            @csrf @method('DELETE')
                            <button class="admin-remove" type="submit">Remove admin</button>
                        </form>
                    @endif
                </details>
            @endforeach
        </section>
@endsection
