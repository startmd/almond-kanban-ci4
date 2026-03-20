<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="bg-surface rounded-xl shadow-lg border border-almond-200 overflow-hidden">
    
    <div class="px-8 py-6 bg-almond-50 border-b border-almond-200">
        <h1 class="text-2xl font-bold text-text-main">Forgot Password</h1>
        <p class="text-text-muted text-sm mt-1">Enter your email to reset password</p>
    </div>
    
    <form action="<?= site_url('forgot-password') ?>" method="post" class="px-8 py-6 space-y-5">
        <?= csrf_field() ?>
        
        <div>
            <label class="block text-sm font-medium text-text-main mb-1">Email Address</label>
            <input type="email" name="email" required
                   class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                   placeholder="you@example.com">
        </div>
        
        <button type="submit" class="w-full py-2.5 px-4 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors">
            Send Reset Link
        </button>
    </form>
    
    <div class="px-8 py-4 bg-almond-50 border-t border-almond-200 text-center">
        <a href="<?= site_url('login') ?>" class="text-sm text-primary-500 hover:text-primary-600 font-medium">← Back to Login</a>
    </div>
</div>
<?= $this->endSection() ?>
