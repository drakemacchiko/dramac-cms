<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(config('app.name', 'Dramac CMS')); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="antialiased">
    <div class="min-h-screen bg-gray-100 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
                <div class="text-center">
                    <h1 class="text-3xl font-extrabold text-gray-900 mb-6">
                        🎉 Dramac CMS
                    </h1>
                    <p class="text-gray-600 mb-8">
                        Your multi-tenant CMS is successfully running!
                    </p>
                    
                    <div class="space-y-4">
                        <?php if(auth()->guard()->check()): ?>
                            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                                Welcome, <?php echo e(Auth::user()->name); ?>!
                            </div>
                            <div class="space-y-2">
                                <a href="<?php echo e(route('dashboard')); ?>" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Go to Dashboard
                                </a>
                                <a href="/admin" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                    Admin Panel (Filament)
                                </a>
                                <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        <?php else: ?>
                            <div class="space-y-2">
                                <a href="<?php echo e(route('login')); ?>" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Login
                                </a>
                                <a href="<?php echo e(route('register')); ?>" class="w-full flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Register
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">🔑 Test Login Credentials:</h3>
                        <div class="bg-gray-50 p-4 rounded-md text-left">
                            <div class="text-sm text-gray-700 space-y-2">
                                <div><strong>Super Admin:</strong></div>
                                <div>Email: <code class="bg-gray-200 px-2 py-1 rounded">super@dramac.local</code></div>
                                <div>Password: <code class="bg-gray-200 px-2 py-1 rounded">password</code></div>
                                
                                <div class="pt-2"><strong>Tenant Admin:</strong></div>
                                <div>Email: <code class="bg-gray-200 px-2 py-1 rounded">admin@demo.dramac.local</code></div>
                                <div>Password: <code class="bg-gray-200 px-2 py-1 rounded">password</code></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6 pt-4 border-t border-gray-200">
                        <h4 class="text-md font-medium text-gray-900 mb-2">🧪 Testing URLs:</h4>
                        <div class="text-sm text-gray-600 space-y-1">
                            <div>• <strong>Admin Panel:</strong> <a href="/admin" class="text-blue-600 hover:text-blue-800">/admin</a></div>
                            <div>• <strong>API:</strong> <a href="/api/pages" class="text-blue-600 hover:text-blue-800">/api/pages</a></div>
                            <div>• <strong>Dashboard:</strong> <a href="/dashboard" class="text-blue-600 hover:text-blue-800">/dashboard</a></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html><?php /**PATH F:\dramac-cms\resources\views/welcome.blade.php ENDPATH**/ ?>