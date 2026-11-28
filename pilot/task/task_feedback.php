<?php
// The task redirects here as:  task_feedback.php?sonaid=<participant id>
$sonaid = isset($_GET['sonaid']) ? trim($_GET['sonaid']) : '';

// !!! Copy the exact completion URL from your SONA study settings, and swap the participant's code for the placeholder below. !!!
// Example shape only: experiment_id and credit_token come from SONA.
$credit_url = 'https://uwaterloo.sona-systems.com/webstudy_credit.aspx?experiment_id=EXPERIMENT_ID&credit_token=CREDIT_TOKEN&survey_code='
              . rawurlencode($sonaid);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Feedback Letter</title>
  <style>
    body { font-family: Arial, Helvetica, sans-serif; background: #f4f4f4; color: #222; margin: 0; padding: 24px; }
    .wrap { max-width: 820px; margin: 0 auto; background: #fff; padding: 28px 32px; border-radius: 6px; }
    h1 { font-size: 1.4em; margin-top: 0; }
    h2 { font-size: 1.05em; margin-bottom: 4px; }
    p { line-height: 1.5; }
    a.button { display: inline-block; margin-top: 16px; padding: 12px 20px; background: #2e7d32; color: #fff; text-decoration: none; border-radius: 4px; }
  </style>
</head>
<body>
<div class="wrap">
  <h1>Feedback Letter</h1>

  <!-- ============================================================================================ -->
  <!-- PASTE YOUR ORE-APPROVED FEEDBACK LETTER TEXT BELOW. The headings are only a guide.            -->
  <!-- ============================================================================================ -->
  <h1>What Makes Something Simple, Logic or Statistics? A Visual Pattern Prediction Study</h1>

  <h2>Researchers</h2>
  <p>Student Investigator: Christina Fan (c24fan@uwaterloo.ca), School of Psychology, University of Waterloo
  <br>
  <br>
  Faculty Supervisor: Dr. Britt Anderson (519-888-4567 x43056), School of Psychology, University of Waterloo</p>
  
  <h2>Thank you!</h2>
  <p>Thank you for your participation in this study and for spending the time to help us with our research.</p>

  <h2>About the study</h2>
  <p>This study is interested in exploring how humans simplify data during their learning
  process. When humans learn something new, we prefer to use the simplest way to learn
  the concept and the related data to it. This idea is referred to as the simplicity principle.
  There have been theoretical accounts seeking to explain how we determine what is
  considered the simplest way to learn. The symbolic logic approach states that we perform
  compression using an internalized mental representation that acts as a “logic rulebook”
  (Planton et al., 2021). The Bayesian approach holds that compression is probabilistic,
  relying on computed relevant probabilities (Goodman et al., 2008).
  <br>
  <br>
  In each block, you were repeatedly presented with sequence patterns that were 12
  triangles in length, repeated 20 times across one block. Two of those patterns were
  designed to be easy to learn if using an internal logical representation when learning the
  rule, but difficult if learned in a probabilistic manner. The third pattern is designed to be
  easy to learn if you were computing the probability of potential pattern sequences as the
  simplest way to learn the pattern, but difficult if learned using an internal logical
  representation.
  <br>
  <br>
  We will compare the learning rate and accuracy across trials in each block to see if
  participants did better on one block than another. This will allow us to infer which
  theoretical account may be a better explanation for the mechanism behind the simplicity
  principle.</p>

  <h2>Anonymity/Confidentiality</h2>
  <p>Data in this study will be used for research purposes only. Your SONA ID number will be
  used to award a credit for your participation, but will not be stored as experimental data.
  Only the random, unique non-identifiable participant ID will be used to refer to your data.
  Your identity will not appear in any report, publication, or presentation resulting from the
  study. Data collected during this study will be maintained for a minimum of 7 years on
  secure University of Waterloo Servers or as needed, on encrypted external drives.
  <br>
  <br>
  In this locked lab, your electronic data will be kept on a password-protected computer, to
  which only researchers associated with this study have access. De-identified data may
  also be submitted to a journal or deposited in online public repositories to support our
  federal granting agency’s policy on open data and will be presented in aggregate form only
  in publications.
  <br>
  <br>
  In the future, should you be interested in the outcome of this study, or the reasons for
  conducting the study in general, please contact Christina Fan by email at
  c24fan@uwaterloo.ca or Britt Anderson at britt@uwaterloo.ca.
  <br>
  <br>
  As a reminder, this study has been reviewed and received ethics clearance through a
  University of Waterloo Research Ethics Board (REB #49136). If you have questions for the
  Board, contact the Office of Research Ethics, toll-free at 1-833-643-2379 (Canada and
  USA), 1-519-888-4440, or reb@uwaterloo.ca. If you have any questions for the researchers,
  contact Christina Fan (c24fan@uwaterloo.ca) or Britt Anderson (britt@uwaterloo.ca). Your
  participation is very much appreciated, and it is our hope that this experience has been
  informative for you.</p>

  <h2>Further reading</h2>
  <p>For Further Reading, you may be interested in these papers:<br><br>
  Goodman, N.D., Tenenbaum, J.B., Feldman, J. and Griffiths, T.L. (2008), A Rational Analysis
  of Rule-Based Concept Learning. Cognitive Science, 32: 108-154. https://doiorg.proxy.lib.uwaterloo.ca/10.1080/03640210701802071
  <br><br>
  Planton, S., van Kerkoerle, T., Abbih, L., Maheu, M., Meyniel, F., Sigman, M., Wang, L.,
  Figueira, S., Romano, S., & Dehaene, S. (2021). A theory of memory for binary sequences:
  Evidence for a mental compression algorithm in humans. PLoS computational biology,
  17(1), e1008598. https://doi.org/10.1371/journal.pcbi.1008598</p>

  <?php if ($sonaid !== ''): ?>
    <p><strong>Please click the button below to receive your course credit through SONA.</strong></p>
    <a class="button" href="<?php echo htmlspecialchars($credit_url, ENT_QUOTES, 'UTF-8'); ?>">Return to SONA to receive credit</a>
  <?php else: ?>
    <p>You may now close this tab.</p>
  <?php endif; ?>
</div>
</body>
</html>
