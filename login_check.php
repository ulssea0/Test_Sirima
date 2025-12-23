<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 400px;
            animation: slideIn 0.5s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .login-header h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .login-header p {
            color: #666;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .error-message {
            background-color: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid #c33;
            display: none;
        }
        
        .error-message.show {
            display: block;
            animation: shake 0.5s;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }
        
        .info-box {
            background-color: #e3f2fd;
            color: #1976d2;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            border-left: 4px solid #1976d2;
        }
        
        .login-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .login-btn:active {
            transform: translateY(0);
        }
        
        .login-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- โลโก้ตรงกลาง -->
        <div style="text-align: center; margin-bottom: 20px;">
            <img src="logo-in.png" alt="Logo" style="width: 120px; height: 120px; object-fit: contain;">
        </div>
        
        <div class="login-header">
            <h1>🔐 เข้าสู่ระบบ</h1>
            <p>กรุณากรอกรหัสนักศึกษาและรหัสผ่านของคุณ</p>
        </div>
        
        <div id="errorMessage" class="error-message"></div>
        
        <div class="info-box">
            <strong>ข้อมูลทดสอบ:</strong><br>
            ใส่รหัสนักศึกษาของคุณ <br>
            รหัสผ่านใส่รหัสนักศึกษาของคุณ
        </div>
        
        <form id="loginForm">
            <div class="form-group">
                <label for="studentId">รหัสนักศึกษา</label>
                <input type="text" id="studentId" name="studentId" placeholder="กรอกรหัสนักศึกษาของคุณ" pattern="[0-9]{11}" maxlength="11" required>
            </div>
            
            <div class="form-group">
                <label for="password">รหัสผ่าน</label>
                <input type="password" id="password" name="password" placeholder="กรอกรหัสนักศึกษาของคุณ" required>
            </div>
            
            <button type="submit" class="login-btn" id="loginBtn">เข้าสู่ระบบ</button>
        </form>
    </div>

    <script>
        // ข้อมูลนักศึกษาตัวอย่าง (ในระบบจริงควรเก็บในฐานข้อมูล)
        const students = [
            { studentId: '67319010015', password: '67319010015', name: 'สิริมา ชมภูก๋า' },
        ];

        const loginForm = document.getElementById('loginForm');
        const errorMessage = document.getElementById('errorMessage');
        const loginBtn = document.getElementById('loginBtn');

        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const studentId = document.getElementById('studentId').value.trim();
            const password = document.getElementById('password').value;
            
            // ตรวจสอบว่ากรอกข้อมูลครบหรือไม่
            if (!studentId || !password) {
                showError('❌ กรุณากรอกรหัสนักศึกษาและรหัสผ่าน');
                return;
            }
            
            // ตรวจสอบรูปแบบรหัสนักศึกษา (ต้องเป็นตัวเลข 11 หลัก)
            if (!/^\d{11}$/.test(studentId)) {
                showError('❌ รหัสนักศึกษาต้องเป็นตัวเลข 11 หลัก');
                return;
            }
            
            // ตรวจสอบว่ามีรหัสนักศึกษานี้ในระบบหรือไม่
            const studentExists = students.find(s => s.studentId === studentId);
            
            if (!studentExists) {
                // ไม่มีรหัสนักศึกษานี้ในระบบ
                showError('❌ ไม่พบรหัสนักศึกษานี้ในระบบ');
                return;
            }
            
            // ตรวจสอบรหัสผ่าน
            const student = students.find(s => s.studentId === studentId && s.password === password);
            
            if (student) {
                // ล็อกอินสำเร็จ
                loginBtn.textContent = '✓ เข้าสู่ระบบสำเร็จ!';
                loginBtn.disabled = true;
                
                // เก็บข้อมูลใน localStorage
                localStorage.setItem('isLoggedIn', 'true');
                localStorage.setItem('studentId', student.studentId);
                localStorage.setItem('studentName', student.name);
                
                // รอสักครู่แล้วไปหน้า index.php
                setTimeout(() => {
                    window.location.href = 'index.php';
                }, 1000);
            } else {
                // รหัสผ่านไม่ถูกต้อง
                showError('❌ รหัสผ่านไม่ถูกต้อง');
            }
        });

        function showError(message) {
            errorMessage.textContent = message;
            errorMessage.classList.add('show');
            
            setTimeout(() => {
                errorMessage.classList.remove('show');
            }, 3000);
        }

        // ตรวจสอบว่าล็อกอินอยู่แล้วหรือไม่
        window.addEventListener('load', function() {
            if (localStorage.getItem('isLoggedIn') === 'true') {
                // ถ้าล็อกอินอยู่แล้ว ให้ไปหน้า index.php
                window.location.href = 'index.php';
            }
        });
    </script>
</body>
</html>