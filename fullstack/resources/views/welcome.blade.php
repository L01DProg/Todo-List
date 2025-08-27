@extends('layouts.app')

@section('content')
    <div class="content-header bg-light p-3">
        <div class="container-fluid">
            <div class="row mb-2 d-flex justify-content-between align-items-center">
                <div class="col-auto">
                    <h4 class="text-dark">Todo List</h4>
                </div>
                <div class="col-auto">
                    <ul class="nav">
                        <li class="nav-item">
                            <a href="{{route('pages.login')}}" class="nav-link text-dark">Login</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('pages.register')}}" class="nav-link text-dark">Register</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="container main-content">
        <h2 class="mb-4">Welcome to Your Todo Application</h2>
        <p>Organize your tasks efficiently and boost your productivity!</p>

        <div class="text-center my-4">
            <img src="{{ asset('images/background.jpg') }}" class="img-fluid rounded shadow-sm" alt="A relevant image for the Todo app" style="max-width: 400px;">
            <p class="mt-2 text-muted">Achieve your dreams and organize your goals with a simple todo list.</p>
        </div>

        <div class="row">
            <div class="col-md-6">
                <h3>About Our App</h3>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
            </div>
            <div class="col-md-6">
                <h3>Features</h3>
                <ul>
                    <li>Easy task management</li>
                    <li>User-friendly interface</li>
                    <li>Secure login and registration</li>
                    <li>Progress tracking</li>
                </ul>
            </div>
        </div>
    </div>

    <footer class="mt-auto py-3 bg-dark text-white text-center">
        <div class="container">
            <p>&copy; 2025 Todo App. All rights reserved.</p>
        </div>
    </footer>
@endsection
