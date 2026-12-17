const fs = require('fs').promises;
const path = require('path');
const nodemailer = require('nodemailer');

const transporter = nodemailer.createTransport({
  host: 'smtp.zoho.in',
  port: 465,
  secure: true, // Use SSL
  auth: {
    user: process.env.ZOHO_EMAIL,
    pass: process.env.ZOHO_PASSWORD,
  },
});

exports.sendForgetPasswordEmail = async (toEmail, userName, otpCode, changePasswordURL) => {
  try {
    // Read the HTML template file
    const templatePath = path.join(__dirname, '../templates/otp_email_template.html');
    let emailTemplate = await fs.readFile(templatePath, 'utf-8');

    // Replace the placeholder with the actual data
    emailTemplate = emailTemplate.replace('{{userName}}', userName);
    emailTemplate = emailTemplate.replace('{{otp}}', otpCode);
    emailTemplate = emailTemplate.replace('{{changePasswordURL}}', changePasswordURL);

    const mailOptions = {
      from: process.env.ZOHO_EMAIL,
      to: toEmail,
      subject: 'Password Reset Request',
      html: emailTemplate,
    };

    console.log('Email: ', process.env.ZOHO_EMAIL);
    console.log('Pass: ', process.env.ZOHO_PASSWORD);

    // Send the email
    const info = await transporter.sendMail(mailOptions);
    console.log('Email sent: %s', info.messageId);
    console.log('Preview URL: %s', nodemailer.getTestMessageUrl(info));

    return true;
  } catch (error) {
    console.error('Error sending email:', error);
    return false;
  }
}

