<?php
// SONA should send participants here as:  consent.php?id=%SURVEY_CODE%
$sonaid = isset($_GET['id']) ? trim($_GET['id']) : '';
$protocol = 'task';   // must match the folder name that holds sequencetask.php and data/
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Information and Consent</title>
  <style>
    body { font-family: Arial, Helvetica, sans-serif; background: #f4f4f4; color: #222; margin: 0; padding: 24px; }
    .wrap { max-width: 820px; margin: 0 auto; background: #fff; padding: 28px 32px; border-radius: 6px; }
    h1 { font-size: 1.4em; margin-top: 0; }
    h2 { font-size: 1.05em; margin-bottom: 4px; }
    p, li { line-height: 1.5; }
    .letter { max-height: 60vh; overflow-y: auto; border: 1px solid #ccc; padding: 14px 18px; margin: 16px 0; background: #fafafa; }
    .choices { display: flex; gap: 12px; margin-top: 12px; flex-wrap: wrap; }
    button { font-size: 1em; padding: 12px 20px; cursor: pointer; border-radius: 4px; border: 1px solid #555; }
    #yes { background: #2e7d32; color: #fff; border-color: #2e7d32; }
    #no  { background: #fff; color: #222; }
    .note { color: #a00; font-weight: bold; }
  </style>
</head>
<body>
<div class="wrap">
<?php if ($sonaid === ''): ?>
  <h1>Missing participant ID</h1>
  <p class="note">This page must be opened from the SONA study link. Please return to SONA and click the study link again.</p>
<?php else: ?>
  <div id="consent-screen">
    <h1>Information and Consent</h1>

    <!-- ============================================================================================ -->
    <!-- PASTE YOUR PRE-APPROVED INFORMATION AND CONSENT LETTER TEXT BELOW, exactly as approved.       -->
    <!-- The headings here are only a guide to the usual sections; replace everything in the box.     -->
    <!-- ============================================================================================ -->
    <div class="letter">
      <h1>What Makes Something Simple, Logic or Statistics? A Visual Pattern Prediction Study</h1>

      <h2>Researchers</h2>
      <p>Student Investigator: Christina Fan (c24fan@uwaterloo.ca), School of Psychology,
      University of Waterloo
      <br>
      <br>
      Faculty Supervisor: Dr. Britt Anderson (519-888-4567 x43056), School of Psychology,
      University of Waterloo</p>

      <h2>Purpose</h2>
      <p>You are invited to participate in a research study in the School of Psychology at the
      University of Waterloo. This study explores whether people have a preferred way of
      simplifying data during learning.</p>

      <h2>Procedure</h2>
      <p>You will be asked to complete a brief demographic survey before beginning the study. We
      will ask you to indicate your age and sex in this survey. If you do not wish to disclose this,
      you may skip these sections by pressing the next button on the screen.
      <br>
      <br>
      There are three blocks to this study. In the first block, the first trial begins by presenting a
      triangle that is either pointing up or down on the screen. You will be asked to guess whether
      you think the next triangle will be pointing up or down by pressing the up or down arrow
      keys on your keyboard. The next triangle will not appear until you make your prediction.
      Once you make your prediction, the current trial ends and the new trial begins as the next
      triangle appears. Each triangle is a part of a pattern sequence that is 12 triangles in length,
      which will be repeated to you multiple times throughout the block. You should try your best
      to make correct predictions throughout the block.
      <br>
      <br>
      Once the block ends, a break will be offered with instructions to press a button on your
      keyboard once you are ready to continue. The procedure for the second block is exactly the
      same as the first, except a different pattern sequence of 12 triangles will be shown. You
      should continue to try your best to make correct predictions throughout this block. Another
      break will be offered between the end of the second block and beginning of the third block.
      Again, the 12-triangle pattern will vary from the first two blocks. The study ends once the
      last trial of the third block is presented, and you will be redirected to the feedback letter.</p>

      <h2>Risks and Benefits</h2>
      <p>Participation in this study will not provide any direct personal benefit to you. Data from this
      study may contribute to the understanding of the simplicity principle mechanism in human
      learning. 
      <br>
      <br>
      There are no known or anticipated risks from participating in this research. The amount of
      concentration needed for the study is less than or equal to that required for performing
      everyday tasks, thus no negative impacts are expected.</p>

      <h2>Study Length</h2>
      <p>This study is expected to take no more than 60 minutes.</p>

      <h2>Renumeration</h2>
      <p>Participants will receive 1.0 SONA participation credit. If you take less than an hour to
      complete the study, the credit you receive will be rounded up to the nearest half an hour.</p>

      <h2>Confidentiality</h2>
      <p>Data in this study will be used for research purposes only. Your SONA ID number will
      identify you to award a credit for your participation. Your identity will not appear in any
      report, publication, or presentation resulting from the study. Your identity will be confidential.
      <br>
      <br>
      Information and data collected will be strictly confidential and will be maintained for a
      minimum of 7 years on secure University of Waterloo Servers or as needed, on encrypted
      external drives. Authorized researchers who are associated with the study will only have access to the data.
      <br>
      <br>
      De-identified data related to your participation may be submitted to an open access
      repository or journal (i.e., the data may be publicly available). These data will be completely
      deidentified/anonymized prior to submission by removing all personally identifying
      information (names, email addresses, and certain identifying demographic information)
      before submission and will be presented in aggregate form in publications. This process is
      integral to the research process as it allows other researchers to verify results and avoid
      duplicating research. Other individuals may access these data by accessing the open
      access repository. Although the dataset without identifiers may be shared publicly, your
      identity will always remain confidential.</p>

      <h2>Voluntary participation and withdrawal</h2>
      <p>Your participation is voluntary. During this study, you can withdraw at any time without
      penalty or loss of participation credit by pressing the Q key on your keyboard. However, since
      data collected is de-identified, please note that researchers will have no way of knowing
      which data belongs to which participant.</p>

      <h2>Questions and ethics clearance</h2>
      <p>To obtain results from the study or if you have any questions or concerns, please contact the researchers stated above.
      This study has been reviewed by and received ethics clearance through a University of
      Waterloo Research Ethics Board (REB 49136). If you have questions for the Board, contact
      the Office of Research Ethics, toll-free at 1-833-643-2379 (Canada and USA), 1-519-888-
      4440, or reb@uwaterloo.ca. 
      <br>
      <br>
      For all other questions, after receiving this letter, or if you
      would like additional information to assist you in reaching a decision about participation,
      please feel free to ask the student investigator, Christina Fan (c24fan@uwaterloo.ca), or a
      faculty supervisor, Britt Anderson (britt@uwaterloo.ca).</p>

      <h2>Consent</h2>
      <p>I agree to participate in this study described above being conducted by Christina Fan, and
      Dr. Britt Anderson of the University of Waterloo School of Psychology. I have made this
      decision based on the information I read in the Information Letter. I am aware that I can
      withdraw from the study at any time without penalty or loss of participation credit. By
      agreeing to participate in the study, you are not waiving your legal rights or releasing the
      investigator(s) or involved institution(s) from their legal and professional responsibilities.
      I also understand that this study has been reviewed by and received ethics clearance
      through a University of Waterloo Research Ethics Board (REB 49136) and that I may contact
      the Office of Research Ethics, toll-free at 1-833-643-2379 (Canada and USA), 1-519-888-
      4440, or reb@uwaterloo.ca.
      <br>
      <br>
      For all other questions contact Christina Fan at c24fan@uwaterloo.ca<p>
    </div>

    <p><strong>Do you consent to participate in this study?</strong></p>
    <form id="consent-form" action="task/sequencetask.php" method="post">
      <input type="hidden" name="sonaid" value="<?php echo htmlspecialchars($sonaid, ENT_QUOTES, 'UTF-8'); ?>">
      <input type="hidden" name="protocol" value="<?php echo htmlspecialchars($protocol, ENT_QUOTES, 'UTF-8'); ?>">
      <input type="hidden" name="consent" value="Accept">
      <input type="hidden" name="device" id="device" value="">
      <div class="choices">
        <button type="submit" id="yes">Yes, I consent to participate</button>
        <button type="button" id="no">No, I do not consent</button>
      </div>
    </form>
  </div>

  <div id="declined-screen" style="display:none;">
    <h1>Thank you</h1>
    <p>You have chosen not to participate, and no data have been collected.</p>
    <p><strong>You may now close this tab.</strong></p>
  </div>

  <div id="device-screen" style="display:none;">
    <h1>Keyboard required</h1>
    <p>Phones and tablets are not allowed for this study, and no data have been collected.</p>
    <p>Please return using a laptop or desktop computer with a keyboard.</p>
  </div>

  <script>
    // "No" never submits anything: it just swaps the screen
    document.getElementById('no').addEventListener('click', function () {
      document.getElementById('consent-screen').style.display = 'none';
      document.getElementById('declined-screen').style.display = 'block';
    });

    // Block phones and tablets here, before sequencetask.php reserves a data file.
    // Empty data files are used to count dropouts, so these users must never reach it.
    document.getElementById('consent-form').addEventListener('submit', function (e) {
      var isTouchOnly = window.matchMedia('(pointer: coarse)').matches &&
                        !window.matchMedia('(any-pointer: fine)').matches;
      if (isTouchOnly) {
        e.preventDefault();
        document.getElementById('consent-screen').style.display = 'none';
        document.getElementById('device-screen').style.display = 'block';
        return;
      }
      document.getElementById('device').value = 'keyboard';
    });
  </script>
<?php endif; ?>
</div>
</body>
</html>
