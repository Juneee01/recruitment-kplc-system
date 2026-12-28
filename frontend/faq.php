<?php
session_start();
include '../backend/db_connect.php';

// Get FAQ data
$faqs = $conn->query("SELECT * FROM faqs WHERE status='active' ORDER BY order_by ASC");

// Get count
$count = $faqs ? $faqs->num_rows : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - KPLC Recruitment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { 
            background: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .faq-container { 
            max-width: 900px; 
            margin: 100px auto 40px; 
            padding: 30px; 
            background: white; 
            border-radius: 12px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
        }
        .faq-header {
            text-align: center;
            padding: 20px 0 30px;
        }
        .faq-header h1 {
            color: #1a3a5c;
            font-weight: 700;
        }
        .faq-header .subtitle {
            color: #6c757d;
            font-size: 16px;
        }
        .faq-search {
            max-width: 500px;
            margin: 20px auto;
        }
        .faq-item { 
            border-bottom: 1px solid #e9ecef; 
            padding: 18px 0; 
            cursor: pointer;
            transition: background 0.2s;
        }
        .faq-item:hover {
            background: #f8f9fa;
            padding-left: 10px;
            padding-right: 10px;
            border-radius: 8px;
        }
        .faq-item:last-child { 
            border-bottom: none; 
        }
        .faq-question { 
            font-weight: 600; 
            font-size: 16px;
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            color: #1a3a5c;
        }
        .faq-question:hover { 
            color: #2a5f8f; 
        }
        .faq-question .icon {
            transition: transform 0.3s;
            font-size: 20px;
            color: #2a5f8f;
        }
        .faq-question .icon.rotated {
            transform: rotate(180deg);
        }
        .faq-answer { 
            display: none; 
            padding-top: 12px; 
            color: #495057; 
            line-height: 1.7;
        }
        .faq-answer.show { 
            display: block; 
        }
        .faq-category {
            display: inline-block;
            padding: 2px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            background: #e9ecef;
            color: #495057;
            margin-bottom: 5px;
        }
        .faq-empty {
            text-align: center;
            padding: 40px 20px;
        }
        .faq-empty i {
            font-size: 48px;
            color: #dee2e6;
        }
        .navbar-brand { 
            font-weight: 700; 
        }
        .badge-count {
            background: #2a5f8f;
            color: white;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 12px;
        }
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #2a5f8f;
            color: white;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            opacity: 0;
            transition: opacity 0.3s;
            box-shadow: 0 4px 12px rgba(42,95,143,0.3);
            z-index: 999;
        }
        .back-to-top.visible {
            opacity: 1;
        }
        .back-to-top:hover {
            background: #1a3a5c;
            color: white;
        }
        @media (max-width: 768px) {
            .faq-container { margin: 80px 15px 20px; padding: 15px; }
        }
    </style>
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">⚡ KPLC Careers</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#jobs">Vacancies</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#about">About</a></li>
                    <li class="nav-item"><a class="nav-link active" href="faq.php">FAQ</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#contact">Contact</a></li>
                    <?php if(isset($_SESSION['user'])): ?>
                        <li class="nav-item"><a class="nav-link" href="my_applications.php">My Applications</a></li>
                        <li class="nav-item"><a class="btn btn-outline-light btn-sm ms-2" href="../backend/logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="btn btn-outline-light me-2" href="login1.html">Login</a></li>
                        <li class="nav-item"><a class="btn btn-warning" href="register1.html">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- FAQ Section -->
    <div class="container">
        <div class="faq-container">
            <div class="faq-header">
                <h1><i class="bi bi-question-circle" style="color: #2a5f8f;"></i> Frequently Asked Questions</h1>
                <p class="subtitle">Find answers to the most common questions about our recruitment process</p>
                
                <!-- Search -->
                <div class="faq-search">
                    <div class="input-group">
                        <input type="text" id="faqSearch" class="form-control" placeholder="Search questions..." onkeyup="searchFAQ()">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                    </div>
                </div>
                
                <div class="mt-2">
                    <span class="badge-count"><?php echo $count; ?> Questions</span>
                </div>
            </div>

            <!-- FAQ List -->
            <div id="faqList">
                <?php if($faqs && $faqs->num_rows > 0): ?>
                    <?php $i = 1; while($faq = $faqs->fetch_assoc()): ?>
                        <div class="faq-item" data-question="<?php echo strtolower($faq['question']); ?>" data-answer="<?php echo strtolower($faq['answer']); ?>">
                            <div class="faq-question" onclick="toggleFAQ(this)">
                                <span>
                                    <span class="faq-category">Q<?php echo $i; ?></span>
                                    <?php echo htmlspecialchars($faq['question']); ?>
                                </span>
                                <span class="icon"><i class="bi bi-chevron-down"></i></span>
                            </div>
                            <div class="faq-answer">
                                <?php echo nl2br(htmlspecialchars($faq['answer'])); ?>
                            </div>
                        </div>
                        <?php $i++; ?>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="faq-empty">
                        <i class="bi bi-chat-dots"></i>
                        <h5 class="mt-3">No FAQs Available</h5>
                        <p class="text-muted">Check back later for frequently asked questions.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Still Have Questions? -->
            <div class="mt-4 p-4 bg-light rounded text-center">
                <h5><i class="bi bi-envelope"></i> Still have questions?</h5>
                <p class="text-muted">Contact our HR team for more assistance</p>
                <a href="mailto:hr@kplc.co.ke" class="btn btn-primary">
                    <i class="bi bi-envelope"></i> Contact HR
                </a>
                <a href="index.php#contact" class="btn btn-outline-primary">
                    <i class="bi bi-chat"></i> Contact Form
                </a>
            </div>
        </div>
    </div>

    <!-- Back to Top Button -->
    <a href="#" class="back-to-top" id="backToTop">
        <i class="bi bi-chevron-up"></i>
    </a>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center p-3 mt-4">
        <div class="container">
            <p class="mb-0">&copy; 2026 Kenya Power & Lighting Company. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // =============================================
        // Toggle FAQ Answer
        // =============================================
        function toggleFAQ(element) {
            const answer = element.nextElementSibling;
            const icon = element.querySelector('.icon i');
            
            // Close all other answers
            document.querySelectorAll('.faq-answer').forEach(function(item) {
                if (item !== answer) {
                    item.classList.remove('show');
                }
            });
            document.querySelectorAll('.faq-question .icon i').forEach(function(item) {
                if (item !== icon) {
                    item.className = 'bi bi-chevron-down';
                }
            });
            
            // Toggle current
            answer.classList.toggle('show');
            if (answer.classList.contains('show')) {
                icon.className = 'bi bi-chevron-up';
            } else {
                icon.className = 'bi bi-chevron-down';
            }
        }

        // =============================================
        // Search FAQ
        // =============================================
        function searchFAQ() {
            const searchTerm = document.getElementById('faqSearch').value.toLowerCase();
            const items = document.querySelectorAll('.faq-item');
            
            items.forEach(function(item) {
                const question = item.getAttribute('data-question') || '';
                const answer = item.getAttribute('data-answer') || '';
                
                if (question.includes(searchTerm) || answer.includes(searchTerm)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        // =============================================
        // Back to Top Button
        // =============================================
        window.onscroll = function() {
            const btn = document.getElementById('backToTop');
            if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
                btn.classList.add('visible');
            } else {
                btn.classList.remove('visible');
            }
        };

        // =============================================
        // Open first FAQ by default
        // =============================================
        document.addEventListener('DOMContentLoaded', function() {
            const firstFaq = document.querySelector('.faq-item .faq-question');
            if (firstFaq) {
                setTimeout(function() {
                    toggleFAQ(firstFaq);
                }, 300);
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>