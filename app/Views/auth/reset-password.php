<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="bg-surface rounded-xl shadow-lg border border-almond-200 overflow-hidden">
    
    <div class="px-8 py-6 bg-almond-50 border-b border-almond-200">
        <h1 class="text-2xl font-bold text-text-main">Reset Password</h1>
        <p class="text-text-muted text-sm mt-1">Enter your new password</p>
    </div>
    
    <form action="<?= site_url('reset-password') ?>" method="post" class="px-8 py-6 space-y-5">
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="<?= esc($token) ?>">
        
        <div>
            <label class="block text-sm font-medium text-text-main mb-1">New Password</label>
            <input type="password" name="password" required minlength="6"
                   class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                   placeholder="••••••••">
        </div>
        
        <div>
            <label class="block text-sm font-medium text-text-main mb-1">Confirm Password</label>
            <input type="password" name="password_confirm" required minlength="6"
                   class="w-full px-4 py-2.5 border border-almond-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                   placeholder="••••••••">
        </div>
        
        <button type="submit" class="w-full py-2.5 px-4 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors">
            Reset Password
        </button>
    </form>
</div>
<?= $this->endSection() ?>
