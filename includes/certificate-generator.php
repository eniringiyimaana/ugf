<?php
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/functions.php';

// If you don't have FPDF, you can download it or use this simple HTML/CSS to PDF method
class CertificateGenerator {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function generateCertificate($certificate_id) {
        $certificate = $this->db->fetch("
            SELECT c.*, CONCAT(u.first_name, ' ', u.last_name) as full_name, u.email, co.title as course_title
            FROM certificates c
            JOIN users u ON c.user_id = u.id
            JOIN courses co ON c.course_id = co.id
            WHERE c.id = ?
        ", [$certificate_id]);
        
        if (!$certificate) {
            return false;
        }
        
        // Create HTML content for certificate
        $html = $this->getCertificateHTML($certificate);
        
        // Save as PDF using HTML2PDF or similar
        $filename = "certificate_{$certificate['certificate_number']}.pdf";
        $filepath = CERTIFICATE_UPLOADS . $filename;
        
        // Using HTML to PDF (requires dompdf or similar)
        // For now, we'll save the HTML version
        file_put_contents(CERTIFICATE_UPLOADS . "{$filename}.html", $html);
        
        // Update certificate with PDF path (wrapped in try-catch in case pdf_path column doesn't exist)
        try {
            $this->db->update('certificates', ['pdf_path' => $filename], 'id = ?', [$certificate_id]);
        } catch (\PDOException $e) {
            // Ignore if pdf_path column doesn't exist
        }
        
        return $filepath;
    }
    
    public function getCertificateHTML($certificate) {
        $verification_url = SITE_URL . "/certificate-verify.php?code=" . $certificate['certificate_number'];
        
        return '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Certificate of Completion</title>
            <style>
                @page {
                    size: landscape;
                    margin: 0;
                }
                body {
                    font-family: "Georgia", serif;
                    margin: 0;
                    padding: 0;
                    background: #f5f5f5;
                }
                .certificate {
                    width: 1100px;
                    height: 800px;
                    margin: 50px auto;
                    background: white;
                    position: relative;
                    border: 20px solid #ec4899;
                    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
                }
                .certificate-content {
                    padding: 40px;
                    text-align: center;
                    height: 100%;
                    background: linear-gradient(135deg, #fff 0%, #fce7f3 100%);
                }
                .logo {
                    text-align: center;
                    margin-bottom: 20px;
                }
                .logo img {
                    max-height: 80px;
                }
                .title {
                    font-size: 48px;
                    color: #ec4899;
                    margin-bottom: 20px;
                    font-weight: bold;
                    text-transform: uppercase;
                    letter-spacing: 3px;
                }
                .subtitle {
                    font-size: 20px;
                    color: #666;
                    margin-bottom: 40px;
                    border-bottom: 2px solid #ec4899;
                    display: inline-block;
                    padding-bottom: 10px;
                }
                .recipient {
                    font-size: 48px;
                    color: #333;
                    margin: 30px 0;
                    font-weight: bold;
                }
                .course {
                    font-size: 32px;
                    color: #ec4899;
                    margin: 20px 0;
                    font-weight: bold;
                }
                .description {
                    font-size: 16px;
                    color: #666;
                    margin: 20px 0;
                    line-height: 1.6;
                }
                .date {
                    font-size: 16px;
                    color: #666;
                    margin: 30px 0;
                }
                .certificate-number {
                    font-size: 12px;
                    color: #999;
                    position: absolute;
                    bottom: 20px;
                    left: 40px;
                }
                .qr-code {
                    position: absolute;
                    bottom: 20px;
                    right: 40px;
                    text-align: center;
                }
                .qr-code img {
                    width: 80px;
                    height: 80px;
                }
                .signature {
                    margin-top: 40px;
                    border-top: 1px solid #ddd;
                    padding-top: 20px;
                    display: inline-block;
                    width: 300px;
                }
                .signature-line {
                    margin-top: 10px;
                    font-size: 12px;
                    color: #666;
                }
            </style>
        </head>
        <body>
            <div class="certificate">
                <div class="certificate-content">
                    <div class="logo">
                        <img src="' . ASSETS_URL . '/images/logo.png" alt="UNITED GIRLS FOUNDATION">
                    </div>
                    
                    <div class="title">Certificate of Completion</div>
                    <div class="subtitle">This certificate is proudly presented to</div>
                    
                    <div class="recipient">' . htmlspecialchars($certificate['full_name']) . '</div>
                    
                    <div class="description">for successfully completing the course</div>
                    
                    <div class="course">' . htmlspecialchars($certificate['course_title']) . '</div>
                    
                    <div class="description">including all required modules and passing the final assessment<br>
                    with a score that meets the established standards of excellence.</div>
                    
                    <div class="date">Issued on: ' . date('F d, Y', strtotime($certificate['issue_date'])) . '</div>
                    
                    <div class="signature">
                        <img src="' . ASSETS_URL . '/images/signature.png" style="height: 50px;" alt="Signature">
                        <div class="signature-line">Executive Director</div>
                        <div class="signature-line">UNITED GIRLS FOUNDATION</div>
                    </div>
                    
                    <div class="certificate-number">
                        Certificate No: ' . $certificate['certificate_number'] . '
                    </div>
                    
                    <div class="qr-code">
                        <img src="' . $certificate['qr_code'] . '" alt="QR Code">
                        <div class="signature-line">Verify at:<br>' . $verification_url . '</div>
                    </div>
                </div>
            </div>
        </body>
        </html>';
    }
}
?>