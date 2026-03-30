<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="bg-surface rounded-xl shadow-lg border border-almond-200 overflow-hidden">
    
    <!-- Header -->
    <div class="px-8 py-6 bg-almond-50 border-b border-almond-200">
        <h1 class="text-2xl font-bold text-text-main">Create Account</h1>
        <p class="text-text-muted text-sm mt-1">Join Almond Kanban and start managing your projects</p>
    </div>
    
    <!-- Form -->
    <form action="<?= site_url('register') ?>" method="post" class="px-8 py-6 space-y-5">
        <?= csrf_field() ?>
        
        <!-- Email -->
        <div>
            <label class="block text-sm font-medium text-text-main mb-1">Email Address</label>
            <input type="email" name="email" required
                   class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                   placeholder="you@example.com"
                   value="<?= old('email') ?>">
            <?php if (session('errors.email')): ?>
                <p class="text-xs text-red-600 mt-1"><?= session('errors.email') ?></p>
            <?php endif; ?>
        </div>
        
        <!-- Password -->
        <div>
            <label class="block text-sm font-medium text-text-main mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                   placeholder="At least 8 characters">
            <?php if (session('errors.password')): ?>
                <p class="text-xs text-red-600 mt-1"><?= session('errors.password') ?></p>
            <?php endif; ?>
        </div>

        <!-- Confirm Password -->
        <div>
            <label class="block text-sm font-medium text-text-main mb-1">Confirm Password</label>
            <input type="password" name="password_confirm" required
                   class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                   placeholder="Repeat your password">
            <?php if (session('errors.password_confirm')): ?>
                <p class="text-xs text-red-600 mt-1"><?= session('errors.password_confirm') ?></p>
            <?php endif; ?>
        </div>
        
        <div class="flex items-center">
            <input type="checkbox" required class="w-4 h-4 text-primary-500 border-almond-200 rounded focus:ring-primary-500">
            <span class="ml-2 text-sm text-text-muted">I agree to the <a href="#" class="text-primary-500 hover:underline">Terms & Conditions</a></span>
        </div>
        
        <!-- Submit Button -->
        <button type="submit" 
                class="w-full py-2.5 px-4 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors flex items-center justify-center space-x-2">
            <span>Create Account</span>
        </button>
    </form>
    
    <!-- Divider -->
    <div class="px-8 py-4 bg-almond-50 border-t border-almond-200 text-center">
        <p class="text-sm text-text-muted">
            Already have an account? <a href="<?= site_url('login') ?>" class="text-primary-500 hover:text-primary-600 font-medium">Sign in here</a>
        </p>
    </div>
</div>
<?= $this->endSection() ?>
