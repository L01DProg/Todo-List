<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title>
    <!--
        Include Tailwind CSS from the CDN.
        This provides all the necessary utility classes for styling.
    -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!--
        Include Inter font from Google Fonts for a clean, modern look.
    -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">
    
    <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-md mx-auto">
        @yield('content')    
        
    </div>
</body>
</html>
