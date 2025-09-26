<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

// Fetch user info
include 'config.php';
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($username);
$stmt->fetch();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CyberGuard Academy</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <section class="dashboard">
        <h2 class="welcome-message">Welcome, <?php echo htmlspecialchars($username); ?>!</h2>
        <p class="intro-text">Exclusive content on protecting your online presence:</p>

        <div class="resources-container">
            <div class="resource">
                <h4>Phishing Attacks</h4>
                <p>Phishing is a fraudulent attempt to obtain sensitive information such as usernames, passwords, and credit card details by disguising as a trustworthy entity in electronic communications.</p>
                <p><strong>How to Recognize Phishing:</strong></p>
                <ul>
                    <li>Check for suspicious email addresses.</li>
                    <li>Look for grammatical errors and poor formatting.</li>
                    <li>Be cautious of links and attachments.</li>
                </ul>
            </div>
            <div class="resource">
                <h4>Password Safety</h4>
                <p>Maintaining strong password safety is crucial for protecting your online accounts from unauthorized access. Always use complex passwords that combine letters, numbers, and symbols.</p>
                <p><strong>Best Practices:</strong></p>
                <ul>
                    <li>Use a password manager to keep track of complex passwords.</li>
                    <li>Enable two-factor authentication (2FA) where possible.</li>
                    <li>Regularly change your passwords, especially for sensitive accounts.</li>
                </ul>
            </div>
            <div class="resource">
                <h4>Secure Browsing</h4>
                <p>Secure browsing practices help protect your personal information and reduce the risk of cyber attacks. Always use secure connections and be mindful of the websites you visit.</p>
                <p><strong>Tips for Secure Browsing:</strong></p>
                <ul>
                    <li>Look for HTTPS in the URL, indicating a secure connection.</li>
                    <li>Use a reputable VPN to protect your online activities.</li>
                    <li>Avoid accessing sensitive information over public Wi-Fi networks.</li>
                </ul>
            </div>
            <div class="resource">
                <h4>Social Engineering</h4>
                <p>Social engineering involves manipulating individuals into divulging confidential information. This can be done through various tactics, including phishing and pretexting.</p>
                <p><strong>How to Defend Against Social Engineering:</strong></p>
                <ul>
                    <li>Be skeptical of unsolicited requests for sensitive information.</li>
                    <li>Verify the identity of anyone asking for personal details.</li>
                    <li>Educate yourself and others about common social engineering tactics.</li>
                </ul>
            </div>
        </div>
        
        <!-- Additional Information Section -->
        <section class="info-section">
            <h3>Tips & Updates</h3>
            <ul>
                <li>Always enable two-factor authentication on your accounts.</li>
                <li>Regularly update your passwords to enhance security.</li>
                <li>Be cautious of emails from unknown sources.</li>
            </ul>
        </section>
    </section>

    <footer>
        <p>&copy; 2024 CyberGuard Academy. All rights reserved.</p>
    </footer>
</body>
</html>