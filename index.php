<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>โปรไฟล์นักศึกษา</title>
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
            padding: 20px;
        }
        
        /* โลโก้มุมซ้ายบน */
        .logo {
            position: fixed;
            top: 20px;
            left: 20px;
            background: white;
            padding: 15px 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
            z-index: 100;
        }
        
        /* ปุ่มออกจากระบบมุมขวาบน */
        .logout-btn-top {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #dc3545;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
            transition: all 0.3s;
            z-index: 100;
        }
        
        .logout-btn-top:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(220, 53, 69, 0.4);
        }
        
        .container {
            max-width: 900px;
            margin: 80px auto 20px;
            padding: 20px;
        }
        
        .profile-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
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
        
        .profile-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .profile-header h1 {
            color: #333;
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .profile-header p {
            color: #666;
            font-size: 16px;
        }
        
        .profile-content {
            display: flex;
            gap: 40px;
            align-items: flex-start;
            flex-wrap: wrap;
        }
        
        .profile-image-section {
            flex: 0 0 250px;
            text-align: center;
        }
        
        .profile-image {
            width: 250px;
            height: 250px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid #667eea;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            margin-bottom: 15px;
        }
        
        .profile-image-placeholder {
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 80px;
            color: white;
            border: 5px solid white;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            margin: 0 auto 15px;
        }
        
        .profile-info-section {
            flex: 1;
            min-width: 300px;
        }
        
        .info-group {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 15px;
            transition: all 0.3s;
        }
        
        .info-group:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }
        
        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            padding: 12px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }
        
        .info-item:last-child {
            margin-bottom: 0;
        }
        
        .info-label {
            font-weight: 600;
            color: #667eea;
            min-width: 140px;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .info-value {
            color: #333;
            font-size: 16px;
            flex: 1;
        }
        
        .section-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }
        
        @media (max-width: 768px) {
            .profile-content {
                flex-direction: column;
                align-items: center;
            }
            
            .profile-info-section {
                width: 100%;
            }
            
            .logo {
                font-size: 18px;
                padding: 10px 15px;
            }
            
            .logout-btn-top {
                padding: 10px 18px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <!-- โลโก้ -->
    <div class="logo">
        🎓 ระบบนักศึกษา
    </div>
    
    <!-- ปุ่มออกจากระบบ -->
    <button class="logout-btn-top" onclick="logout()">
        🚪 ออกจากระบบ
    </button>
    
    <div class="container">
        <div class="profile-card">
            <div class="profile-header">
                <h1>👤 ข้อมูลโปรไฟล์</h1>
                <p>ข้อมูลส่วนตัวของนักศึกษา</p>
            </div>
            
            <div class="profile-content">
                <!-- รูปโปรไฟล์ -->
                <div class="profile-image-section">
                        <img src="unnamed (1).jpg" alt="Profile" class="profile-image">
                    </div>
                
                <!-- ข้อมูลโปรไฟล์ -->
                <div class="profile-info-section">
                    <div class="info-group">
                        <div class="section-title">ข้อมูลพื้นฐาน</div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                👤 ชื่อ-นามสกุล:
                            </div>
                            <div class="info-value" id="studentName">สิริมา ชมภูก๋า</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                🎓 รหัสนักศึกษา:
                            </div>
                            <div class="info-value" id="studentId">67319010015</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                🎂 วันเกิด:
                            </div>
                            <div class="info-value">17 กุมภาพันธ์ 2549</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                🎈 อายุ:
                            </div>
                            <div class="info-value">19 ปี</div>
                        </div>
                    </div>
                    
                    <div class="info-group">
                        <div class="section-title">ข้อมูลร่างกาย</div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                📏 ความสูง:
                            </div>
                            <div class="info-value">165 ซม.</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                ⚖️ น้ำหนัก:
                            </div>
                            <div class="info-value">52 กก.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // ตรวจสอบว่าล็อกอินแล้วหรือไม่
        window.addEventListener('load', function() {
            if (localStorage.getItem('isLoggedIn') !== 'true') {
                // ถ้ายังไม่ได้ล็อกอิน ให้กลับไปหน้า login
                window.location.href = 'login.html';
                return;
            }
            
            // โหลดข้อมูลจาก localStorage
            const studentName = localStorage.getItem('studentName');
            const studentId = localStorage.getItem('studentId');
            
            if (studentName) {
                document.getElementById('studentName').textContent = studentName;
            }
            if (studentId) {
                document.getElementById('studentId').textContent = studentId;
            }
        });
        
        function logout() {
            if (confirm('คุณต้องการออกจากระบบใช่หรือไม่?')) {
                localStorage.removeItem('isLoggedIn');
                localStorage.removeItem('studentId');
                localStorage.removeItem('studentName');
                window.location.href = 'login_check.php';
            }
        }
    </script>
</body>
</html>