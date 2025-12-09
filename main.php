<?php
require_once 'config.php';

// Ensure user is logged in
requireLogin();

$conn = getDBConnection();

// Get user data
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM candidates WHERE id = ?";

// Handle resume upload using centralized logic
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["resume"])) {
    $fileValidation = validateFileUpload($_FILES["resume"]);
    if ($fileValidation === true) {
        $resumePath = handleFileUpload($_FILES["resume"], 'resume_' . $user_id . '_');
        if ($resumePath) {
            $update_sql = "UPDATE candidates SET resume_path = ? WHERE id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("si", $resumePath, $user_id);
            if ($update_stmt->execute()) {
                $success = "Resume uploaded successfully!";
                $user['resume_path'] = $resumePath;
            } else {
                $error = "Error updating database.";
            }
        } else {
            $error = "Sorry, there was an error uploading your file.";
        }
    } else {
        $error = $fileValidation;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Internship & Job Portal</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Montserrat', 'Roboto', Arial, sans-serif;
      background: linear-gradient(120deg, #e0eafc 0%, #cfdef3 100%);
      min-height: 100vh;
      margin: 0;
    }
    header {
      background: rgba(255,255,255,0.22);
      backdrop-filter: blur(12px);
      box-shadow: 0 6px 24px rgba(78, 84, 200, 0.1);
      border-bottom: 1.5px solid rgba(78,84,200,0.13);
      position: static;
      width: 100%;
      padding: 0;
      height: auto;
    }
    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }
    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 1.5rem;
      font-weight: 700;
      color: #4e54c8;
      background: linear-gradient(135deg, #4e54c8 30%, #8f94fb 70%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    nav {
      display: flex;
      justify-content: center;
      gap: 20px;
      padding: 10px 0;
      background: transparent;
      backdrop-filter: blur(10px);
    }
    nav a {
      color: #4e54c8;
      text-decoration: none;
      font-weight: 600;
      font-size: 0.95rem;
      display: flex;
      align-items: center;
      gap: 5px;
      padding: 6px 16px;
      border-radius: 18px;
      background: rgba(255,255,255,0.45);
      transition: background 0.2s, color 0.2s, box-shadow 0.2s;
      box-shadow: 0 2px 8px rgba(78,84,200,0.07);
      position: relative;
    }
    nav a:hover {
      background: linear-gradient(135deg, #4e54c8, #8f94fb);
      color: #fff;
      box-shadow: 0 8px 25px rgba(78,84,200,0.12);
      text-decoration: none;
    }
    .hero {
      background: linear-gradient(135deg, #4e54c8, #8f94fb);
      color: #fff;
      padding: 70px 0 60px 0;
      border-radius: 0 0 32px 32px;
      box-shadow: 0 10px 40px rgba(78,84,200,0.13);
      margin-bottom: 40px;
      position: relative;
      overflow: hidden;
    }
    .hero .container {
      display: flex;
      align-items: center;
      gap: 40px;
      position: relative;
      z-index: 1;
      flex-wrap: wrap;
    }
    .hero-content {
      flex: 1 1 320px;
      z-index: 1;
    }
    .hero-content h1 {
      font-size: 2.7rem;
      font-weight: 800;
      margin-bottom: 20px;
      letter-spacing: 1.5px;
      background: linear-gradient(135deg, #fff 40%, #8f94fb 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .hero-content p {
      font-size: 1.25rem;
      color: #e0eafc;
      margin-bottom: 28px;
      font-weight: 500;
    }
    .hero-image {
      flex: 1 1 320px;
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 1;
    }
    .hero-image img {
      max-width: 340px;
      border-radius: 28px;
      box-shadow: 0 8px 32px rgba(255,255,255,0.16), 0 2px 14px rgba(78,84,200,0.13);
      transition: transform 0.4s, box-shadow 0.4s;
    }
    .hero-image img:hover {
      transform: scale(1.05) rotate(-2deg);
      box-shadow: 0 16px 48px rgba(255,127,80,0.13);
    }
    .btn {
      display: inline-block;
      padding: 14px 32px;
      border-radius: 30px;
      text-decoration: none;
      font-weight: 700;
      font-size: 1.13rem;
      background: linear-gradient(135deg, #ff7f50, #ff9f50);
      color: #fff;
      box-shadow: 0 4px 15px rgba(255, 127, 80, 0.18);
      margin-right: 15px;
      margin-top: 10px;
      transition: transform 0.18s, box-shadow 0.18s, background 0.22s;
      border: none;
      outline: none;
      cursor: pointer;
      position: relative;
      overflow: hidden;
    }
    .btn:last-child { margin-right: 0; }
    .btn:hover {
      background: linear-gradient(135deg, #4e54c8, #8f94fb);
      color: #fff;
      transform: translateY(-3px) scale(1.04);
      box-shadow: 0 8px 25px rgba(78,84,200,0.16);
    }
    .section {
      padding: 60px 0 40px 0;
      background: transparent;
    }
    .section h2 {
      font-size: 2.2rem;
      background: linear-gradient(135deg, #4e54c8, #8f94fb);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 30px;
      font-weight: 700;
      letter-spacing: 1.2px;
    }
    .card-container {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 28px;
      margin-top: 18px;
    }
    .card {
      background: rgba(255,255,255,0.85);
      border-radius: 22px;
      padding: 30px 22px;
      box-shadow: 0 10px 30px rgba(78,84,200,0.12);
      transition: transform 0.32s, box-shadow 0.32s;
      position: relative;
      overflow: hidden;
    }
    .card:hover {
      transform: translateY(-10px) scale(1.03);
      box-shadow: 0 20px 48px rgba(255,127,80,0.16);
    }
    .card h3 {
      color: #4e54c8;
      margin-bottom: 12px;
      font-size: 1.23rem;
      font-weight: 700;
    }
    .card p {
      color: #444;
      font-size: 1.05rem;
      margin-bottom: 0;
    }
    @media (max-width: 900px) {
      .hero .container { flex-direction: column; gap: 26px; }
      .hero-content, .hero-image { flex: 1 1 100%; }
      .hero-image img { max-width: 90vw; }
    }
    @media (max-width: 600px) {
      .profile-container, .container { padding: 0 5vw; }
      .hero { padding: 38px 0 32px 0; border-radius: 0 0 18px 18px; }
      .section { padding: 38px 0 22px 0; }
      .card { padding: 20px 10px; }
      nav { gap: 10px; }
      nav a { padding: 7px 10px; font-size: 1rem; }
    }
    
    /* Card styles */
    .card {
      position: relative;
      overflow: hidden;
    }
    
    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, #4e54c8, #8f94fb);
      opacity: 0;
      transition: opacity 0.3s;
      z-index: 0;
    }
    
    .card:hover {
      transform: translateY(-10px) rotateX(5deg);
      box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    }
    
    .card:hover::before {
      opacity: 0.05;
    }
    
    .card h3 {
      color: #4e54c8;
      margin-bottom: 15px;
      position: relative;
      z-index: 1;
    }
    
    .card p {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 8px;
    }
    
    .card p i {
      color: #4e54c8;
    }
    
    .skill-tag {
      display: inline-block;
      padding: 5px 12px;
      background: rgba(78, 84, 200, 0.1);
      border-radius: 15px;
      margin: 5px;
      font-size: 0.9rem;
      transition: all 0.3s;
    }
    
    .card:hover .skill-tag {
      background: rgba(78, 84, 200, 0.2);
      transform: translateY(-2px);
    }
    
    /* Resume Form */
    .two-column {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 40px;
      align-items: center;
    }
    
    form {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      padding: 35px;
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    form:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    }
    
    .form-group {
      margin-bottom: 25px;
      position: relative;
    }
    
    .form-group label {
      display: block;
      margin-bottom: 10px;
      font-weight: 600;
      color: var(--dark);
      font-size: 0.95rem;
      letter-spacing: 0.5px;
    }
    
    .form-group input[type="text"],
    .form-group input[type="email"],
    .form-group input[type="password"],
    .form-group textarea {
      width: 100%;
      padding: 14px 18px;
      border: 2px solid #e0e0e0;
      border-radius: 15px;
      font-size: 1rem;
      transition: all 0.3s;
      background: rgba(248, 249, 250, 0.8);
      backdrop-filter: blur(5px);
      transform-style: preserve-3d;
    }
    
    .form-group input[type="text"]:focus,
    .form-group input[type="email"]:focus,
    .form-group input[type="password"]:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: var(--primary);
      background: var(--white);
      box-shadow: 0 0 0 4px rgba(78, 84, 200, 0.15);
      transform: translateZ(10px);
    }
    
    .form-group input[type="text"]::placeholder,
    .form-group input[type="email"]::placeholder,
    .form-group input[type="password"]::placeholder,
    .form-group textarea::placeholder {
      color: #a0a0a0;
      font-size: 0.9rem;
    }
    
    .file-upload {
      position: relative;
      margin-top: 15px;
    }
    
    .file-label {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      background: rgba(248, 249, 250, 0.8);
      border: 2px dashed #e0e0e0;
      border-radius: 12px;
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .file-label:hover {
      background: rgba(248, 249, 250, 0.95);
      border-color: var(--primary);
      transform: translateY(-2px);
    }
    
    .file-label i {
      font-size: 1.2rem;
      margin-right: 10px;
      color: var(--primary);
    }
    
    button[type="submit"] {
      width: 100%;
      padding: 16px 24px;
      background: linear-gradient(135deg, var(--primary), #8f94fb);
      color: var(--white);
      border: none;
      border-radius: 12px;
      font-size: 1.1rem;
      font-weight: 600;
      letter-spacing: 0.5px;
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      text-transform: uppercase;
      box-shadow: 0 4px 15px rgba(78, 84, 200, 0.3);
    }
    
    button[type="submit"]:hover {
      background: linear-gradient(135deg, #3a3f9d, #6b70e0);
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(78, 84, 200, 0.4);
    }
    
    button[type="submit"]:active {
      transform: translateY(1px);
    }
    
    /* Accent Section */
    .accent {
      background: var(--gradient-primary);
      color: var(--white);
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    
    .accent::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect width="100" height="100" fill="none"/><path d="M0 0 L100 100 M100 0 L0 100" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></svg>');
      opacity: 0.1;
    }
    
    .accent h2 {
      color: var(--white);
    }
    
    .accent h2::after {
      left: 50%;
      transform: translateX(-50%);
    }
    
    .stats {
      display: flex;
      justify-content: center;
      gap: 40px;
      margin-top: 30px;
    }
    
    .stat {
      text-align: center;
      transform: translateZ(20px);
    }
    
    .stat .number {
      font-size: 2.5rem;
      font-weight: 700;
      display: block;
      background: var(--gradient-secondary);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    
    /* Footer */
    footer {
      background: linear-gradient(135deg, rgba(78, 84, 200, 0.9), rgba(143, 148, 251, 0.9));
      color: #fff;
      padding: 30px 0 20px;
      border-radius: 32px 32px 0 0;
      box-shadow: 0 -10px 30px rgba(78, 84, 200, 0.1);
    }
    
    .footer-content {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 30px;
      margin-bottom: 20px;
    }
    
    footer h3 {
      margin-bottom: 15px;
      position: relative;
      padding-bottom: 8px;
    }
    
    footer h3::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: 0;
      width: 30px;
      height: 2px;
      background: var(--secondary);
    }
    
    .social-links {
      display: flex;
      gap: 12px;
      margin-top: 15px;
    }
    
    .social-links a {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 32px;
      height: 32px;
      background: rgba(255,255,255,0.1);
      color: var(--white);
      border-radius: 50%;
      transition: all 0.3s;
    }
    
    .social-links a:hover {
      background: var(--secondary);
      transform: translateY(-3px);
    }
    
    footer ul {
      list-style: none;
    }
    
    footer ul li {
      margin-bottom: 8px;
    }
    
    footer ul li a {
      color: var(--white);
      opacity: 0.8;
      text-decoration: none;
    }
    
    footer ul li a:hover {
      opacity: 1;
      color: var(--secondary);
    }
    
    .footer-bottom {
      text-align: center;
      padding-top: 20px;
      border-top: 1px solid rgba(255,255,255,0.1);
      font-size: 0.9rem;
      opacity: 0.7;
    }
    
    /* Responsive */
    @media (max-width: 992px) {
      .two-column, .hero .container {
        grid-template-columns: 1fr;
      }
      
      .hero-content, .hero-image {
        text-align: center;
      }
    }
    
    @media (max-width: 768px) {
      nav {
        flex-direction: column;
        gap: 10px;
      }
      
      .stats {
        flex-direction: column;
        gap: 20px;
      }
    }
    
    /* Status Messages */
    .status-message {
      padding: 18px 25px;
      margin: 25px 0;
      border-radius: 12px;
      text-align: center;
      font-weight: 500;
      animation: slideIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      backdrop-filter: blur(5px);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    @keyframes slideIn {
      from {
        transform: translateY(-20px);
        opacity: 0;
      }
      to {
        transform: translateY(0);
        opacity: 1;
      }
    }

    .success {
      background: linear-gradient(135deg, rgba(212, 237, 218, 0.9), rgba(40, 167, 69, 0.1));
      color: #155724;
      border-left: 4px solid #28a745;
    }

    .error {
      background: linear-gradient(135deg, rgba(248, 215, 218, 0.9), rgba(220, 53, 69, 0.1));
      color: #721c24;
      border-left: 4px solid #dc3545;
    }

    /* User Welcome */
    .user-welcome {
      text-align: center;
      padding: 20px;
      background: linear-gradient(135deg, var(--primary), #8f94fb);
      color: white;
      margin-bottom: 35px;
      box-shadow: 0 4px 20px rgba(78, 84, 200, 0.3);
      border-radius: 15px;
      backdrop-filter: blur(5px);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .user-welcome a {
      color: white;
      text-decoration: none;
      padding: 10px 20px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 25px;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      font-weight: 500;
      letter-spacing: 0.5px;
      backdrop-filter: blur(5px);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .user-welcome a:hover {
      background: rgba(255, 255, 255, 0.3);
      transform: translateY(-3px);
      box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
    }

    /* Form Section Enhancement */
    .section#resume {
      background: linear-gradient(135deg, rgba(248, 249, 250, 0.8), rgba(255, 255, 255, 0.9));
      padding: 60px 0;
      position: relative;
      overflow: hidden;
    }

    .section#resume::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect width="100" height="100" fill="none"/><path d="M0 0 L100 100 M100 0 L0 100" stroke="rgba(78, 84, 200, 0.05)" stroke-width="1"/></svg>');
      opacity: 0.5;
      z-index: 0;
    }

    .section#resume .container {
      position: relative;
      z-index: 1;
    }

    .section#resume h2 {
      font-size: 2.2rem;
      margin-bottom: 15px;
      background: linear-gradient(135deg, var(--primary), #8f94fb);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .section#resume p {
      font-size: 1.1rem;
      color: #555;
      margin-bottom: 30px;
    }

    /* Search Container */
    .search-container {
      margin-bottom: 30px;
    }

    .search-bar {
      position: relative;
      margin-bottom: 15px;
    }

    .search-bar input {
      width: 100%;
      padding: 12px 20px 12px 45px;
      border: 2px solid #e0e0e0;
      border-radius: 12px;
      font-size: 1rem;
      transition: all 0.3s;
      background: rgba(248, 249, 250, 0.8);
    }

    .search-bar input:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(78, 84, 200, 0.15);
    }

    .search-bar i {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--primary);
    }

    .search-filters {
      display: flex;
      gap: 15px;
    }

    .search-filters select {
      flex: 1;
      padding: 10px 15px;
      border: 2px solid #e0e0e0;
      border-radius: 12px;
      background: rgba(248, 249, 250, 0.8);
      font-size: 0.95rem;
      transition: all 0.3s;
    }

    .search-filters select:focus {
      outline: none;
      border-color: var(--primary);
    }

    @media (max-width: 768px) {
      .search-filters {
        flex-direction: column;
      }
    }

    /* Load More Button */
    .load-more-btn {
      display: block;
      margin: 30px auto;
      padding: 12px 30px;
      background: var(--gradient-primary);
      color: var(--white);
      border: none;
      border-radius: 30px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
      box-shadow: 0 4px 15px rgba(78, 84, 200, 0.3);
      position: relative;
      overflow: hidden;
    }
    
    .load-more-btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(255,255,255,0.1);
      transform: translateX(-100%);
      transition: transform 0.3s;
    }
    
    .load-more-btn:hover::before {
      transform: translateX(0);
    }
    
    .load-more-btn:hover {
      transform: translateY(-3px) translateZ(10px);
      box-shadow: 0 8px 25px rgba(78, 84, 200, 0.4);
    }

    .show-less-btn {
      background: linear-gradient(135deg, #6c757d, #495057);
    }

    .show-less-btn:hover {
      box-shadow: 0 8px 25px rgba(108, 117, 125, 0.4);
    }

    /* No Results Message */
    .no-results {
      text-align: center;
      padding: 30px;
      background: rgba(248, 249, 250, 0.8);
      border-radius: 12px;
      color: #666;
      font-size: 1.1rem;
    }

    /* Add profile section styles */
    .profile-section {
      background: var(--white);
      padding: 2rem;
      border-radius: 10px;
      box-shadow: var(--shadow);
      margin-bottom: 2rem;
    }

    .profile-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 2rem;
    }

    .profile-info {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 2rem;
    }

    .info-card {
      background: var(--light);
      padding: 1.5rem;
      border-radius: 8px;
    }

    .info-card h3 {
      color: var(--primary);
      margin-bottom: 1rem;
    }

    .upload-section {
      background: var(--light);
      padding: 1.5rem;
      border-radius: 8px;
      margin-top: 1rem;
    }

    .upload-section form {
      display: flex;
      gap: 1rem;
      align-items: center;
    }

    .upload-section input[type="file"] {
      flex: 1;
      padding: 0.5rem;
      border: 2px solid #ddd;
      border-radius: 4px;
    }

    .upload-section button {
      background: var(--primary);
      color: var(--white);
      padding: 0.5rem 1rem;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      transition: all 0.3s;
    }

    .upload-section button:hover {
      background: var(--secondary);
    }

    .message {
      padding: 1rem;
      border-radius: 4px;
      margin: 1rem 0;
    }

    .success {
      background: #d4edda;
      color: #155724;
    }

    .error {
      background: #f8d7da;
      color: #721c24;
    }
    /* Additional styles */
    .red-heading, #resume-heading {
      color: #cc0000 !important; /* Darker red for better visibility */
      font-weight: 900 !important; /* Maximum font weight */
      font-size: 2.5rem !important;
      text-shadow: 2px 2px 3px rgba(0,0,0,0.3);
      background: #fff;
      display: inline-block;
      z-index: 100;
      padding: 15px 20px;
      border-radius: 8px;
      border: 3px solid #cc0000;
      margin-bottom: 20px;
      letter-spacing: 1.5px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
      position: relative;
      overflow: hidden;
    }
    
    /* Add a highlight effect to the red heading */
    .red-heading::before, #resume-heading::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
      animation: shine 2s infinite;
    }
    
    @keyframes shine {
      to { left: 100%; }
    }
    body {
      font-family: 'Montserrat', 'Roboto', Arial, sans-serif;
      background: linear-gradient(120deg, #e0eafc 0%, #cfdef3 100%);
      min-height: 100vh;
      margin: 0;
    }
  </style>
</head>
<body>
  
  <header>
    <div class="container">
      <div class="logo">
        <i class="fas fa-laptop-code"></i>
        <h1>CareerConnect</h1>
      </div>
    </div>
  </header>

  <nav>
    <a href="#jobs"><i class="fas fa-briefcase"></i> Jobs</a>
    <a href="#internships"><i class="fas fa-graduation-cap"></i> Internships</a>
    <?php if (isset($_SESSION['user_id'])): ?>
      <a href="profile.php" title="My Profile"><i class="fas fa-user-circle"></i> Profile</a>
      <a href="logout.php" title="Logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    <?php else: ?>
      <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
      <a href="signup.php"><i class="fas fa-user-plus"></i> Sign Up</a>
    <?php endif; ?>
  </nav>

  <div class="hero">
    <div class="container">
      <div class="hero-content">
        <h1>Your Career Starts Here</h1>
        <p>Find opportunities tailored to your skills, interests, and goals. Get hired faster than ever.</p>
        <a href="#jobs" class="btn primary">Browse Jobs</a>
        <a href="#resume" class="btn secondary">Submit Resume</a>
      </div>
      <div class="hero-image">
        <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Career Growth">
      </div>
    </div>
  </div>

  <section class="section" id="jobs">
    <div class="container">
      <h2>Latest Job Listings</h2>
      <div class="search-container">
        <div class="search-bar">
          <input type="text" id="jobSearch" placeholder="Search jobs by title, company, or location...">
          <i class="fas fa-search"></i>
        </div>
        <div class="search-filters">
          <select id="locationFilter">
            <option value="">All Locations</option>
            <option value="remote">Remote</option>
            <option value="bengaluru">Bengaluru</option>
            <option value="mumbai">Mumbai</option>
            <option value="pune">Pune</option>
            <option value="delhi">Delhi</option>
          </select>
          <select id="typeFilter">
            <option value="">All Types</option>
            <option value="full-time">Full-time</option>
            <option value="part-time">Part-time</option>
            <option value="internship">Internship</option>
          </select>
        </div>
      </div>
      <div class="card-container" id="jobCards"></div>
    </div>
  </section>

  <section class="section" id="internships">
    <div class="container">
      <h2>Available Internships</h2>
      <div class="card-container" id="internshipCards"></div>
    </div>
  </section>

  <section class="section" id="resume">
    <div class="container">
      <div class="two-column">
        <div>
          <h2 id="resume-heading" class="red-heading">Submit Your Resume</h2>
          <p>Let employers discover your talent. Fill in your details and upload a professional resume to get personalized recommendations.</p>
        </div>
        <form action="main.php" method="post" enctype="multipart/form-data">
          <div class="form-group">
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" required>
          </div>
          <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
          </div>
          <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
          </div>
          <div class="form-group">
            <label for="resume">Upload Resume:</label>
            <div class="file-upload">
              <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx" required>
              <label for="resume" class="file-label">
                <i class="fas fa-upload"></i>
                <span>Choose file</span>
              </label>
            </div>
            <small class="file-info">Accepted formats: PDF, DOC, DOCX</small>
          </div>
          <button type="submit">Submit Application</button>
        </form>
      </div>
    </div>
  </section>

  <section class="section accent" id="recommendations">
    <div class="container">
      <h2>Personalized Recommendations</h2>
      <p>Our AI-powered system matches your profile with the best-suited opportunities in real time.</p>
      <div class="stats">
        <div class="stat">
          <span class="number">500+</span>
          <span>Companies</span>
        </div>
        <div class="stat">
          <span class="number">10k+</span>
          <span>Job Listings</span>
        </div>
        <div class="stat">
          <span class="number">95%</span>
          <span>Success Rate</span>
        </div>
      </div>
    </div>
  </section>

  <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
  <section class="section" id="profile">
    <div class="container">
      <div class="profile-card">
        <div class="profile-header">
          <div class="profile-avatar">
            <i class="fas fa-user-circle"></i>
          </div>
          <h2><?php echo htmlspecialchars($_SESSION['name']); ?></h2>
          <p class="profile-email"><?php echo htmlspecialchars($_SESSION['email']); ?></p>
        </div>
        <div class="profile-content">
          <div class="profile-stats">
            <div class="stat">
              <span class="stat-value">0</span>
              <span class="stat-label">Applications</span>
            </div>
            <div class="stat">
              <span class="stat-value">0</span>
              <span class="stat-label">Saved Jobs</span>
            </div>
          </div>
          <div class="profile-actions">
            <a href="#" class="btn primary">Edit Profile</a>
            <a href="#" class="btn secondary">View Applications</a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <footer>
    <div class="container">
      <div class="footer-content">
        <div>
          <h3>CareerConnect</h3>
          <p>Your bridge to professional success.</p>
          <div class="social-links">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-linkedin"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
          </div>
        </div>
        <div>
          <h3>Quick Links</h3>
          <ul>
            <li><a href="#jobs">Jobs</a></li>
            <li><a href="#internships">Internships</a></li>
            <li><a href="#resume">Submit Resume</a></li>
          </ul>
        </div>
        <div>
          <h3>Contact Us</h3>
          <p><i class="fas fa-envelope"></i> info@careerconnect.com</p>
          <p><i class="fas fa-phone"></i> +91 8721990673</p>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2025 CareerConnect. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <script>
    // Sample job data with more details
    const jobs = [
      { 
        id: 1,
        title: 'Junior Web Developer', 
        company: 'TechNova Solutions', 
        location: 'Remote',
        type: 'full-time',
        description: 'Looking for a passionate junior web developer to join our team.',
        skills: ['HTML', 'CSS', 'JavaScript', 'React']
      },
      { 
        id: 2,
        title: 'Data Analyst Intern', 
        company: 'DataMind Analytics', 
        location: 'Bengaluru',
        type: 'internship',
        description: 'Internship opportunity for data analysis enthusiasts.',
        skills: ['Python', 'SQL', 'Data Visualization']
      },
      { 
        id: 3,
        title: 'UI/UX Designer', 
        company: 'CreativEdge Studio', 
        location: 'Mumbai',
        type: 'full-time',
        description: 'Join our creative team as a UI/UX designer.',
        skills: ['Figma', 'Adobe XD', 'User Research']
      },
      { 
        id: 4,
        title: 'Backend Developer', 
        company: 'TechNova Solutions', 
        location: 'Pune',
        type: 'full-time',
        description: 'Experienced backend developer needed.',
        skills: ['Node.js', 'MongoDB', 'Express']
      },
      { 
        id: 5,
        title: 'Marketing Intern', 
        company: 'BrandNest', 
        location: 'Delhi',
        type: 'internship',
        description: 'Marketing internship for creative minds.',
        skills: ['Social Media', 'Content Writing', 'SEO']
      },
      { 
        id: 6,
        title: 'DevOps Engineer', 
        company: 'CloudTech Solutions', 
        location: 'Hyderabad',
        type: 'full-time',
        description: 'Join our DevOps team to build and maintain cloud infrastructure.',
        skills: ['AWS', 'Docker', 'Kubernetes', 'CI/CD']
      },
      { 
        id: 7,
        title: 'Product Manager', 
        company: 'InnovateTech', 
        location: 'Remote',
        type: 'full-time',
        description: 'Lead product development and strategy for our tech platform.',
        skills: ['Product Strategy', 'Agile', 'Market Research', 'Leadership']
      },
      { 
        id: 8,
        title: 'AI Research Intern', 
        company: 'DeepMind Labs', 
        location: 'Bengaluru',
        type: 'internship',
        description: 'Research internship focusing on machine learning and AI.',
        skills: ['Python', 'TensorFlow', 'PyTorch', 'Research']
      },
      { 
        id: 9,
        title: 'Cybersecurity Analyst', 
        company: 'SecureNet Systems', 
        location: 'Mumbai',
        type: 'full-time',
        description: 'Protect our systems and data from cyber threats.',
        skills: ['Security Analysis', 'Penetration Testing', 'SIEM', 'Network Security']
      },
      { 
        id: 10,
        title: 'Content Writer', 
        company: 'DigitalWords', 
        location: 'Remote',
        type: 'part-time',
        description: 'Create engaging content for our tech blog and documentation.',
        skills: ['Content Writing', 'SEO', 'Technical Writing', 'Research']
      },
      { 
        id: 11,
        title: 'Mobile App Developer', 
        company: 'AppCraft Studios', 
        location: 'Pune',
        type: 'full-time',
        description: 'Develop innovative mobile applications for iOS and Android.',
        skills: ['React Native', 'Swift', 'Kotlin', 'Mobile Development']
      },
      { 
        id: 12,
        title: 'Business Analyst', 
        company: 'StrategyFirst', 
        location: 'Delhi',
        type: 'full-time',
        description: 'Analyze business processes and recommend improvements.',
        skills: ['Data Analysis', 'Process Improvement', 'Business Intelligence', 'SQL']
      },
      { 
        id: 13,
        title: 'Cloud Solutions Architect', 
        company: 'CloudTech Solutions', 
        location: 'Hyderabad',
        type: 'full-time',
        description: 'Design and implement cloud-based solutions for enterprise clients.',
        skills: ['AWS', 'Azure', 'Cloud Architecture', 'System Design']
      },
      { 
        id: 14,
        title: 'Digital Marketing Specialist', 
        company: 'GrowthHackers', 
        location: 'Remote',
        type: 'full-time',
        description: 'Drive digital marketing campaigns and growth strategies.',
        skills: ['Digital Marketing', 'Google Analytics', 'Social Media', 'Content Strategy']
      },
      { 
        id: 15,
        title: 'QA Automation Engineer', 
        company: 'QualityFirst', 
        location: 'Bengaluru',
        type: 'full-time',
        description: 'Develop and maintain automated testing frameworks.',
        skills: ['Selenium', 'JUnit', 'Test Automation', 'Quality Assurance']
      }
    ];

    // Sample internship data with more details
    const internships = [
      { 
        id: 1,
        title: 'Machine Learning Intern', 
        company: 'InnovateAI', 
        location: 'Pune',
        type: 'internship',
        description: 'Work on cutting-edge ML projects.',
        skills: ['Python', 'TensorFlow', 'Data Analysis']
      },
      { 
        id: 2,
        title: 'Marketing Intern', 
        company: 'BrandNest', 
        location: 'Delhi',
        type: 'internship',
        description: 'Learn digital marketing strategies.',
        skills: ['Social Media', 'Content Creation']
      },
      { 
        id: 3,
        title: 'Front-End Developer Intern', 
        company: 'PixelPlay', 
        location: 'Remote',
        type: 'internship',
        description: 'Build beautiful web interfaces.',
        skills: ['HTML', 'CSS', 'JavaScript']
      },
      { 
        id: 4,
        title: 'Data Science Intern', 
        company: 'DataInsights', 
        location: 'Bengaluru',
        type: 'internship',
        description: 'Work with real-world data sets and build predictive models.',
        skills: ['Python', 'R', 'Machine Learning', 'Data Visualization']
      },
      { 
        id: 5,
        title: 'UI/UX Design Intern', 
        company: 'DesignHub', 
        location: 'Mumbai',
        type: 'internship',
        description: 'Create user-centered designs for web and mobile applications.',
        skills: ['Figma', 'Adobe XD', 'User Research', 'Wireframing']
      },
      { 
        id: 6,
        title: 'Backend Development Intern', 
        company: 'TechStack', 
        location: 'Hyderabad',
        type: 'internship',
        description: 'Learn and implement backend development best practices.',
        skills: ['Node.js', 'Express', 'MongoDB', 'REST APIs']
      },
      { 
        id: 7,
        title: 'Content Writing Intern', 
        company: 'ContentCraft', 
        location: 'Remote',
        type: 'internship',
        description: 'Create engaging content for tech blogs and documentation.',
        skills: ['Content Writing', 'SEO', 'Research', 'Editing']
      },
      { 
        id: 8,
        title: 'Digital Marketing Intern', 
        company: 'GrowthMasters', 
        location: 'Delhi',
        type: 'internship',
        description: 'Learn and implement digital marketing strategies.',
        skills: ['Social Media', 'SEO', 'Content Marketing', 'Analytics']
      },
      { 
        id: 9,
        title: 'Mobile App Development Intern', 
        company: 'AppCraft', 
        location: 'Pune',
        type: 'internship',
        description: 'Develop mobile applications for iOS and Android platforms.',
        skills: ['React Native', 'Flutter', 'Mobile Development']
      },
      { 
        id: 10,
        title: 'Cybersecurity Intern', 
        company: 'SecureNet', 
        location: 'Bengaluru',
        type: 'internship',
        description: 'Learn about cybersecurity practices and tools.',
        skills: ['Network Security', 'Ethical Hacking', 'Security Tools']
      }
    ];

    // Constants for pagination
    const ITEMS_PER_PAGE = 6;
    let currentJobPage = 1;
    let currentInternshipPage = 1;

    // Search functionality
    const jobSearch = document.getElementById('jobSearch');
    const locationFilter = document.getElementById('locationFilter');
    const typeFilter = document.getElementById('typeFilter');

    function filterJobs() {
      const searchTerm = jobSearch.value.toLowerCase();
      const location = locationFilter.value.toLowerCase();
      const type = typeFilter.value.toLowerCase();

      const filteredJobs = jobs.filter(job => {
        const matchesSearch = 
          job.title.toLowerCase().includes(searchTerm) ||
          job.company.toLowerCase().includes(searchTerm) ||
          job.location.toLowerCase().includes(searchTerm) ||
          job.skills.some(skill => skill.toLowerCase().includes(searchTerm));

        const matchesLocation = !location || job.location.toLowerCase() === location;
        const matchesType = !type || job.type.toLowerCase() === type;

        return matchesSearch && matchesLocation && matchesType;
      });

      currentJobPage = 1; // Reset to first page when filtering
      renderCards(filteredJobs, 'jobCards', 'loadMoreJobs', currentJobPage);
    }

    function loadMoreJobs() {
      currentJobPage++;
      const filteredJobs = getFilteredJobs();
      renderCards(filteredJobs, 'jobCards', 'loadMoreJobs', currentJobPage);
    }

    function loadMoreInternships() {
      currentInternshipPage++;
      renderCards(internships, 'internshipCards', 'loadMoreInternships', currentInternshipPage);
    }

    function getFilteredJobs() {
      const searchTerm = jobSearch.value.toLowerCase();
      const location = locationFilter.value.toLowerCase();
      const type = typeFilter.value.toLowerCase();

      return jobs.filter(job => {
        const matchesSearch = 
          job.title.toLowerCase().includes(searchTerm) ||
          job.company.toLowerCase().includes(searchTerm) ||
          job.location.toLowerCase().includes(searchTerm) ||
          job.skills.some(skill => skill.toLowerCase().includes(searchTerm));

        const matchesLocation = !location || job.location.toLowerCase() === location;
        const matchesType = !type || job.type.toLowerCase() === type;

        return matchesSearch && matchesLocation && matchesType;
      });
    }

    // Enhanced card rendering with pagination
    function renderCards(data, containerId, loadMoreButtonId, currentPage) {
      const container = document.getElementById(containerId);
      const startIndex = 0;
      const endIndex = currentPage * ITEMS_PER_PAGE;
      const itemsToShow = data.slice(startIndex, endIndex);
      
      if (currentPage === 1) {
        container.innerHTML = ''; // Clear existing cards only on first page
      }

      if (itemsToShow.length === 0 && currentPage === 1) {
        container.innerHTML = '<div class="no-results">No jobs found matching your criteria</div>';
        return;
      }

      itemsToShow.forEach(item => {
        const card = document.createElement('div');
        card.className = 'card';
        card.innerHTML = `
          <h3>${item.title}</h3>
          <p><i class="fas fa-building"></i> ${item.company}</p>
          <p><i class="fas fa-map-marker-alt"></i> ${item.location}</p>
          <p><i class="fas fa-briefcase"></i> ${item.type}</p>
          <div class="description">
            <p>${item.description}</p>
          </div>
          <div class="skills">
            <strong>Required Skills:</strong>
            <div class="skill-tags">
              ${item.skills.map(skill => `<span class="skill-tag">${skill}</span>`).join('')}
            </div>
          </div>
          <a class="btn primary" href="#" onclick="applyForJob(${item.id})">Apply Now</a>
        `;
        container.appendChild(card);
      });

      // Add or update load more/show less buttons
      const loadMoreButton = document.getElementById(loadMoreButtonId);
      const showLessButton = document.getElementById(loadMoreButtonId + 'ShowLess');
      
      if (endIndex < data.length) {
        if (!loadMoreButton) {
          const button = document.createElement('button');
          button.id = loadMoreButtonId;
          button.className = 'load-more-btn';
          button.innerHTML = 'Load More';
          button.onclick = loadMoreButtonId === 'loadMoreJobs' ? loadMoreJobs : loadMoreInternships;
          container.parentNode.appendChild(button);
        }
        if (showLessButton) {
          showLessButton.remove();
        }
      } else if (currentPage > 1) {
        if (loadMoreButton) {
          loadMoreButton.remove();
        }
        if (!showLessButton) {
          const button = document.createElement('button');
          button.id = loadMoreButtonId + 'ShowLess';
          button.className = 'load-more-btn show-less-btn';
          button.innerHTML = 'Show Less';
          button.onclick = loadMoreButtonId === 'loadMoreJobs' ? showLessJobs : showLessInternships;
          container.parentNode.appendChild(button);
        }
} else {
        if (loadMoreButton) {
          loadMoreButton.remove();
        }
        if (showLessButton) {
          showLessButton.remove();
        }
      }
    }

    function showLessJobs() {
      currentJobPage = 1;
      const filteredJobs = getFilteredJobs();
      renderCards(filteredJobs, 'jobCards', 'loadMoreJobs', currentJobPage);
    }

    function showLessInternships() {
      currentInternshipPage = 1;
      renderCards(internships, 'internshipCards', 'loadMoreInternships', currentInternshipPage);
    }

    // Add event listeners for search and filters
    jobSearch.addEventListener('input', filterJobs);
    locationFilter.addEventListener('change', filterJobs);
    typeFilter.addEventListener('change', filterJobs);

    // Initialize 
    document.addEventListener('DOMContentLoaded', function() {
      renderCards(jobs, 'jobCards', 'loadMoreJobs', currentJobPage);
      renderCards(internships, 'internshipCards', 'loadMoreInternships', currentInternshipPage);
    });

    // Apply for job function
    function applyForJob(jobId) {
      const job = jobs.find(j => j.id === jobId);
      if (job) {
        alert(`Applying for ${job.title} at ${job.company}`);
        // Here you can add the actual application logic
      }
    }
  </script>
</body>
</html>