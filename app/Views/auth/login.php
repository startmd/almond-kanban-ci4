<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="bg-surface rounded-xl shadow-lg border border-almond-200 overflow-hidden">
    
    <!-- Header -->
    <div class="px-8 py-6 bg-almond-50 border-b border-almond-200">
        <h1 class="text-2xl font-bold text-text-main">Welcome Back</h1>
        <p class="text-text-muted text-sm mt-1">Sign in to continue to your dashboard</p>
    </div>
    
    <!-- Form -->
    <form action="<?= site_url('login') ?>" method="post" class="px-8 py-6 space-y-5">
        <?= csrf_field() ?>
        
        <!-- Email -->
        <div>
            <label class="block text-sm font-medium text-text-main mb-1">Email Address</label>
            <input type="email" name="email" required
                   class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                   placeholder="you@example.com"
                   value="<?= old('email', session('resend_email')) ?>">
        </div>
        
        <!-- Password -->
        <div>
            <label class="block text-sm font-medium text-text-main mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                   placeholder="••••••••">
        </div>
        
        <!-- Remember & Forgot -->
        <div class="flex items-center justify-between">
            <label class="flex items-center">
                <input type="checkbox" name="remember" class="w-4 h-4 text-primary-500 border-almond-200 rounded focus:ring-primary-500">
                <span class="ml-2 text-sm text-text-muted">Remember me</span>
            </label>
            <a href="<?= site_url('forgot-password') ?>" class="text-sm text-primary-500 hover:text-primary-600 font-medium">Forgot password?</a>
        </div>
        
        <!-- Submit Button -->
        <button type="submit" 
                class="w-full py-2.5 px-4 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors flex items-center justify-center space-x-2">
            <span>Sign In</span>
        </button>
    </form>

    <?php if (session('needs_resend')): ?>
    <div class="px-8 pb-6">
        <form action="<?= site_url('resend-verification') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="email" value="<?= session('resend_email') ?>">
            <button type="submit" class="w-full py-2 px-4 bg-almond-100 hover:bg-almond-200 text-text-main text-sm font-medium rounded-lg transition-colors">
                Resend Verification Email
            </button>
        </form>
    </div>
    <?php endif; ?>
    
    <!-- Footer -->
    <div class="px-8 py-4 bg-almond-50 border-t border-almond-200 text-center">
        <p class="text-sm text-text-muted">
            Don't have an account? <a href="<?= site_url('register') ?>" class="text-primary-500 hover:text-primary-600 font-medium">Create one now</a>
        </p>
    </div>
</div>
<?= $this->endSection() ?>
