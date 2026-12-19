<?php
session_start();
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registration Form</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="card">
    <h1>Course Enquiry</h1>
    <p class="subtitle">Fill in the details below and we'll get back to you.</p>

    <div id="alert" class="alert" role="alert" hidden></div>

    <form id="enquiryForm" action="submit.php" method="POST" novalidate>
      <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

      <div class="hp" aria-hidden="true">
        <label>Leave empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
      </div>

      <div class="field">
        <label for="full_name">Full name</label>
        <input type="text" id="full_name" name="full_name" maxlength="100" required>
        <small class="error" id="err-full_name"></small>
      </div>

      <div class="field">
        <label for="email">Email address</label>
        <input type="email" id="email" name="email" maxlength="150" required>
        <small class="error" id="err-email"></small>
      </div>

      <div class="field">
        <label for="phone">Phone number</label>
        <input type="tel" id="phone" name="phone" maxlength="20" placeholder="" required>
        <small class="error" id="err-phone"></small>
      </div>

      <div class="field">
        <label for="course">Course of interest</label>
        <select id="course" name="course" required>
          <option value="">-- Select a course --</option>
          <option value="web">Web Development</option>
          <option value="data">Data Science</option>
          <option value="design">UI/UX Design</option>
          <option value="cloud">Cloud Computing</option>
        </select>
        <small class="error" id="err-course"></small>
      </div>

      <div class="field">
        <label for="message">Message <span class="counter" id="counter">0/500</span></label>
        <textarea id="message" name="message" rows="4" maxlength="500" required></textarea>
        <small class="error" id="err-message"></small>
      </div>

      <div class="field checkbox">
        <input type="checkbox" id="consent" name="consent" value="1" required>
        <label for="consent">I agree to be contacted about my enquiry.</label>
        <small class="error" id="err-consent"></small>
      </div>

      <button type="submit" id="submitBtn">Submit</button>
    </form>
  </main>

  <script src="script.js"></script>
</body>
</html>
