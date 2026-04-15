<div class="login-container">
    <div class="login-icon">
        <i class="fas fa-lock"></i>
    </div>
    <h2 class="login-title">Admin Login</h2>
    <p class="login-subtitle">Silakan login untuk mengakses panel admin</p>
    
    <form method="post" class="login-form">
        <div class="form-group">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" 
                   placeholder="Masukkan username" required autofocus>
        </div>
        <div class="form-group">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" 
                   placeholder="Masukkan password" required>
        </div>
        <div style="margin-top: 35px;">
            <button type="submit" name="login" class="btn btn-primary btn-block">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </div>
    </form>
    
    <div class="login-footer">
        <i class="fas fa-info-circle"></i> Gunakan username <strong>admin</strong> dan password <strong>admin123</strong>
    </div>
</div>