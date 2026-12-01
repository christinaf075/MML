<?php
// ---- assign a unique participant ID by reserving its data file ----
$protocol = $_POST['protocol'] ?? '';
if (!preg_match('/^[A-Za-z0-9_-]+\z/', $protocol)) {
    http_response_code(400);
    exit('Invalid protocol.');
}

// Only reserve a data file for consenting participants who passed the device check on
// consent.php. Empty data files are counted as dropouts, so nobody else may create one.
if (($_POST['consent'] ?? '') !== 'Accept') {
    exit('Study aborted for lack of consent. No data have been collected.');
}
if (($_POST['device'] ?? '') !== 'keyboard') {
    exit('Phones and tablets are not allowed for this study, and no data have been collected. ' .
         'Please return to SONA using a laptop or desktop computer with a keyboard.');
}

$dataDir = __DIR__ . '/data';
if (!is_dir($dataDir) || !is_writable($dataDir)) {
    http_response_code(500);
    exit('Setup error: data folder missing or not writable. Please contact the researcher.');
}

$pid = null;
for ($i = 0; $i < 100; $i++) {
    $candidate = (string) random_int(100000, 999999);
    $fh = @fopen("$dataDir/{$candidate}_{$protocol}.csv", 'x');   // 'x' = create only if it doesn't exist
    if ($fh !== false) {
        fclose($fh);
        $pid = $candidate;
        break;
    }
}
if ($pid === null) {
    http_response_code(500);
    exit('Could not assign a participant ID. Please contact the researcher.');
}

// session start, taken from the server clock so it doesn't depend on the participant's computer
$sessionStart = new DateTime('now', new DateTimeZone('America/Toronto'));
$sessionDate = $sessionStart->format('Y-m-d');
$sessionTime = $sessionStart->format('H:i:s');
?>

<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
        <title>Sequence Prediction</title>
        <script src="/jspsych/jspsych-8.4.0/jspsych.js"></script>
        <script src="/jspsych/jspsych-8.4.0/plugins/plugin-html-keyboard-response.js"></script>
        <script src="/jspsych/jspsych-8.4.0/plugins/plugin-html-button-response.js"></script>
        <script src="/jspsych/jspsych-8.4.0/plugins/plugin-canvas-keyboard-response.js"></script>
        <script src="/jspsych/jspsych-8.4.0/plugins/plugin-survey-text.js"></script>
        <script src="/jspsych/jspsych-8.4.0/plugins/plugin-survey-multi-choice.js"></script>
        <script src="/jspsych/jspsych-8.4.0/plugins/plugin-html-slider-response.js"></script>
        <link rel="stylesheet" href="/jspsych/jspsych-8.4.0/css/jspsych.css">
        <script src="complexity_table.js"></script>
    <style>
        body, .jspsych-display-element, .jspsych-content {
          color: black;
        }
    </style>
    </head>
    <body>
    <script>
      var jssonaid = <?php echo json_encode($_POST['sonaid']); ?>;
      var jsprotocol = <?php echo json_encode($protocol); ?>;	       
      var jsconsent = <?php echo json_encode($_POST['consent']); ?>;

      if (jsconsent !== "Accept") {
          alert("Study Aborted for Lack of Consent");
          window.location.href = "http://www.uwaterloo.ca/psychology/";
          throw new Error("no consent");
        }
      if (typeof COMPLEXITY === 'undefined' || COMPLEXITY.lot.length !== 4096) {
          alert("Setup error: complexity_table.js did not load.")
          throw new Error("complexity table missing")
}

// complexity of one 12-item window (array of +1/-1), looked up from the precomputed table
      function windowComplexity(win) {
        let idx = 0
        for (let j = 0; j < SEQ_LENGTH; j++) idx = (idx << 1) | (win[j] === 1 ? 1 : 0)
        return { lot: COMPLEXITY.lot[idx], bc: COMPLEXITY.bc[idx], mml: COMPLEXITY.mml[idx] }
}

// block phones and tablets: the task needs arrow keys
var isTouchOnly = window.matchMedia("(pointer: coarse)").matches &&
                  !window.matchMedia("(any-pointer: fine)").matches;
if (isTouchOnly) {
    alert("Phones and tablets are not allowed for this study. " +
          "Please return using a laptop or desktop computer with a keyboard.");
    window.location.href = "https://uwaterloo.sona-systems.com/";
    throw new Error("touch-only device");
}


    // set background colour
      document.body.style.backgroundColor = "grey";

    // initialise jsPsych (v8). The save-and-redirect happens in on_finish, which also fires when endExperiment() is called.
    const participantID = <?php echo json_encode($pid); ?>;

    let withdrew = false

    const jsPsych = initJsPsych({
        on_finish: function() {
          jsPsych.data.addProperties({
            completed: withdrew ? 0 : 1,})

          let datapath = jsprotocol + "/data/"
          let datafilename = participantID + "_" + jsprotocol + ".csv"
          const saveCols = ['participant_id', 'session_date', 'session_time', 'user_agent', 'age', 'sex', 'completed','Condition', 'Block', 'TrialInBlock',
                            'response', 'NextDirection', 'CorrectOptimal', 'CorrectRaw', 'LoT_complexity', 'BC_complexity', 'MML_complexity','key_response','rt','ShownDirection','PredictedSwitch']
          const csvToSave = jsPsych.data.get()
            .filterCustom(function(trial) { return trial.Condition !== undefined })
            .filterColumns(saveCols)
            .csv()

      saveData(datapath, datafilename, csvToSave)
        .then((x) => {
          console.log(x)
          let windowloc = jsprotocol + "_feedback.php?sonaid=" + jssonaid
          window.location.href = windowloc
        })
        .catch((x)=>{
          alert("There was an issue saving your data (error code: "+ x +"). Please screenshot this error message and email it to the researcher so that they are aware of the error. \n\nUpon receiving this email, the researcher will know to manually assign you credit if you do not finish the task.");
          window.location.href = jsprotocol + "_feedback.php?sonaid=" + jssonaid;
        })
      },
      });

    // add participant data to all rows
      jsPsych.data.addProperties({
        participant_id: participantID,
        user_agent: navigator.userAgent,
        session_date: <?php echo json_encode($sessionDate); ?>,
        session_time: <?php echo json_encode($sessionTime); ?>,
        protocol: jsprotocol,
        consent: jsconsent,
      });


    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    /////////////////////////////////////////////////// DESIGN SETTINGS (EDIT HERE) //////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    // Orientation coding used everywhere: +1 = apex pointing UP, -1 = apex pointing DOWN

    const SEQ_LENGTH = 12          // items in one cycle of the sequence
    const REPS_PER_BLOCK = 1      // cycles per block -> 12 x 20 = 240 trials. Set to 1 or 2 while testing.
    const P_SWITCH = 10/12         // Condition 3: probability each triangle flips relative to the previous one
    const RANDOMIZE_BLOCK_ORDER = true   // true = each participant gets the 3 conditions in a random order
    const gap = 500

    // Optional helper: write a sequence as letters, e.g. seqFromString("UUDUDDUDUUDD")  (U = up, D = down)
    function seqFromString(s) {
      return s.split("").map(function(ch) { return ch === "U" ? 1 : -1 })
    }

    // !!! THE TWO FIXED SEQUENCES BELOW ARE DUMMY PLACEHOLDERS. Replace with your real 12-item sequences. !!!
    // Condition 1: BC-cheap  (LoT expensive, MML expensive)
    // Condition 2: LoT-cheap (BC expensive, MML expensive)
    const SEQUENCES_ARE_PLACEHOLDERS = false   // set to false once the real sequences are in
    const CONDITIONS = [
      { id: 1, label: "LoT_cheap",  generation: "fixed",     sequence: [ 1, -1,-1, 1,1,-1, 1,-1, -1, 1,1,-1] },
      { id: 2, label: "BC_cheap", generation: "fixed",     sequence: [ 1,1, -1,-1, 1,-1, -1,1, 1,1, -1,-1] },
      { id: 3, label: "MML_cheap", generation: "generated", sequence: null },
    ]

    // sanity checks so a typo can't silently run the wrong design
    CONDITIONS.forEach(function(cond) {
      if (cond.generation === "fixed") {
        if (!Array.isArray(cond.sequence) || cond.sequence.length !== SEQ_LENGTH ||
            !cond.sequence.every(function(v) { return v === 1 || v === -1 })) {
          alert("Setup error: Condition " + cond.id + " needs a sequence of " + SEQ_LENGTH + " values, each 1 or -1.")
          throw new Error("Bad sequence for condition " + cond.id)
        }
      }
    })
    if (SEQUENCES_ARE_PLACEHOLDERS) {
      alert("WARNING: placeholder sequences are being used. Do not run real participants.")
    }

    const canvasWidth = 1300
    const canvasHeight = 700
    const triangleSideLength = 300   // pixels; side of the equilateral triangle (height = side * sqrt(3)/2, about 260 px)
    const triangleColour = 'white'    // same colour for every triangle
    const VIEW_DIST = 1000            // px; perspective viewing distance for the flip. Smaller = stronger perspective
                                      // (at 1000 the near edge is magnified about 15% at mid-flip)
    // Between trials the triangle rotates for `gap` ms instead of the screen going blank:
    //   next triangle same direction  -> 180 deg about the VERTICAL axis (ends looking identical)
    //   next triangle switches        -> 180 deg about the HORIZONTAL axis (ends pointing the other way)

    const canvasCenterX = canvasWidth/2
    const canvasCenterY = canvasHeight/2

    const triangleHalfHeight = Math.round(triangleSideLength * Math.sqrt(3) / 4)   // equilateral
    const promptY = canvasCenterY + triangleHalfHeight + 60   // 60 px below the triangle's lower edge (perspective overshoot is ~20 px)

    // Practice triangles, in order (+1 up, -1 down). The last item is shown only as the outcome of the
    // last practice prediction, just as in the main blocks. 3 practice trials: up, up, down, then down.
    const PRACTICE_SEQUENCE = [1, 1, -1, -1]

    // response keys (jsPsych 7/8 use key names, not key codes)
    const KEY_UP = 'ArrowUp'
    const KEY_DOWN = 'ArrowDown'
    const KEY_QUIT = 'q'

    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////// INSTRUCTIONS AND COLLECT PPT INFO  /////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    var age = {
      type: jsPsychSurveyText,
      preamble: '<p> Please enter your age in years </p>',
      questions: [
        {prompt: " ", name: 'Age', required: false}
      ],
      on_finish: function(data) {
        jsPsych.data.addProperties({
          age: data.response.Age,
        })
      }
    };

    var page_sex_options = ["Male", "Female", "Intersex","Prefer not to say"];

    var sex = {
      type: jsPsychSurveyMultiChoice,
      questions: [
        {prompt: "What is your sex?", name: 'Sex', options: page_sex_options, required:false},
      ],
      on_finish: function(data) {
        jsPsych.data.addProperties({
          sex: data.response.Sex,
        })
      }
    };

    // helper for plain "text + Next button" screens (replaces the lab's julia-html-form plugin)
    function makeTextScreen(html) {
      return {
        type: jsPsychHtmlButtonResponse,
        stimulus: html,
        choices: ['Next'],
      }
    }

    var welcome = makeTextScreen("<p>Welcome to the experiment!</p>");

    var instructions = makeTextScreen(
        "<p>You will see a triangle at the centre of your screen. " +
        "</p><p>The triangle will be pointing up or down.<br></p>" +
        "<p>Using the <strong>up</strong> and <strong>down</strong> buttons on your keyboard, " +
        "please indicate whether you think the <strong>next</strong> triangle will point up or down.</p>" +
        "<p> The next triangle will not appear until you make your guess.</p>" +
        "<p> <br> <br> Each triangle is part of a pattern sequence that is 12 triangles in length. This sequence will be repeated to you multiple times throught the block. </p>" +
        "<p> Once the block ends, you can take a break if you'd like and press any key once you're ready to continue. If at any point you'd like to withdraw from the study, press the Q key on your keyboard and you will be directed to the feedback letter page.</p>"+
        "<p> There are a total of 3 blocks in this experiment, each with a different pattern sequence. </p>"+
        "<p> Try your best to make correct predictions for each triangle.</p>" +
        "<p> <br> <br> Press the next button to start the practice round!</p>");

    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////// PRACTICE ROUND  ///////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    // Same canvas triangle and same flip as the main task, with practice text added.
    // No data.Condition, so these rows are not saved (as before).
    function makePracticeTrials(seq) {
      var trials = []
      for (let i = 0; i < seq.length - 1; i++) {
        const currentDir = seq[i]
        trials.push({
          type: jsPsychCanvasKeyboardResponse,
          canvas_size: [canvasHeight, canvasWidth],
          stimulus: function(canvas) {
            var ctx = canvas.getContext('2d')
            DrawTriangle(ctx, canvasCenterX, canvasCenterY, triangleSideLength, triangleColour, currentDir)
            drawPrompt(ctx, promptY, true)
          },
          choices: [KEY_UP, KEY_DOWN],
          post_trial_gap: 0,
        })
        trials.push(makeFlipTrial(currentDir, seq[i + 1], promptY, true))
      }
      return trials
    }

    var practiceTrials = makePracticeTrials(PRACTICE_SEQUENCE)

    var start = makeTextScreen("That is the end of the practice round. Press the next button to start the experiment!");

    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////// BUILD THE 3 BLOCKS  ///////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    // Break shown between blocks (not after the last one)
    function makeBreak(blocksDone) {
      return {
        type: jsPsychHtmlKeyboardResponse,
        stimulus: "<p>You have finished block " + blocksDone + " of " + CONDITIONS.length + ".</p>" +
                  "<p>You may take a break if you'd like. The next block will show a new pattern. Press any key when you are ready to continue.</p>",
      }
    }

    // Returns the list of triangle orientations for one block, length = nTrials + 1.
    // Triangle i is shown on trial i, and triangle i+1 is the one the participant is predicting.
    // The extra final item exists only so that the last trial has a correct answer.
    function makeShownSequence(cond, nTrials) {
      var shown = []
      if (cond.generation === "fixed") {
        // fixed 12-item sequence repeated; the item after the last one wraps to the start of the next cycle
        for (var i = 0; i <= nTrials; i++) {
          shown.push(cond.sequence[i % SEQ_LENGTH])
        }
      } else {
        // generated live: first triangle random, then each triangle flips with probability P_SWITCH
        shown.push(Math.random() < 0.5 ? 1 : -1)
        for (var j = 1; j <= nTrials; j++) {
          shown.push(Math.random() < P_SWITCH ? -shown[j-1] : shown[j-1])
        }
      }
      return shown
    }

    function makeBlockTrials(cond, blockNumber) {
      var nTrials = SEQ_LENGTH * REPS_PER_BLOCK
      var shown = makeShownSequence(cond, nTrials)
      var trials = []

      for (let i = 0; i < nTrials; i++) {
        const currentDir = shown[i]
        const nextDir = shown[i + 1]

        const cycleStart = Math.floor(i / SEQ_LENGTH) * SEQ_LENGTH
        const cx = windowComplexity(shown.slice(cycleStart, cycleStart + SEQ_LENGTH))

        trials.push({
          type: jsPsychCanvasKeyboardResponse,
          canvas_size: [canvasHeight, canvasWidth],   // [height, width]
          stimulus: function(canvas) {
            var ctx = canvas.getContext('2d')
            DrawTriangle(ctx, canvasCenterX, canvasCenterY, triangleSideLength, triangleColour, currentDir)
            drawPrompt(ctx, promptY)
          },
          choices: [KEY_UP, KEY_DOWN, KEY_QUIT],
          post_trial_gap: 0,      // the flip trial below replaces the blank gap
          data: {
            Block: blockNumber,                     // 1, 2, 3 = order in which the block was run
            Condition: cond.id,                     // 1, 2, 3 = which design condition
            ConditionLabel: cond.label,
            TrialInBlock: i + 1,
            Cycle: Math.floor(i / SEQ_LENGTH) + 1,  // which pass through the 12-item sequence
            PositionInCycle: (i % SEQ_LENGTH) + 1,
            ShownDirection: currentDir,             // triangle on screen this trial (+1 up, -1 down)
            NextDirection: nextDir,  
            LoT_complexity: cx.lot,
            BC_complexity: cx.bc,
            MML_complexity: cx.mml,               // the triangle the participant is predicting
          },
          on_finish: function(data) {
            // data.response is the key name pressed ('ArrowUp', 'ArrowDown', 'q'); data.rt is the response time in ms
            var key = String(data.response).toLowerCase()
            if (key === KEY_QUIT) {
              data.key_response = "quit"
              data.response = null
              withdrew = true
              jsPsych.abortExperiment('The experiment was ended by pressing Q.')
              return
            }
            var predictedDir = (key === KEY_UP.toLowerCase()) ? 1 : -1
            data.response = predictedDir
            data.key_response = (predictedDir == 1) ? "up" : "down"
            data.PredictedDirection = predictedDir
            data.PredictedSwitch = (predictedDir !== currentDir) ? 1 : 0

            // raw accuracy: did the prediction match the triangle that actually came next?
            data.CorrectRaw = (predictedDir === nextDir) ? 1 : 0

            // optimal-prediction accuracy (the scoring used in the analysis plan):
            //  Conditions 1 & 2: same as raw accuracy
            //  Condition 3: correct = predicting a switch, whatever actually follows
            if (cond.generation === "fixed") {
              data.CorrectOptimal = data.CorrectRaw
            } else {
              data.CorrectOptimal = data.PredictedSwitch
            }
          },
        })

        // rotation from this triangle to the next one; lasts `gap` ms
        trials.push(makeFlipTrial(currentDir, nextDir, promptY))
      }
      return trials
    }

    // order of conditions for this participant
    var conditionOrder = RANDOMIZE_BLOCK_ORDER ? jsPsych.randomization.shuffle(CONDITIONS.slice()) : CONDITIONS.slice()
    jsPsych.data.addProperties({
      ConditionOrder: conditionOrder.map(function(c) { return c.id }).join("-"),
    })

    var allBlocks = []
    conditionOrder.forEach(function(cond, idx) {
      allBlocks = allBlocks.concat(makeBlockTrials(cond, idx + 1))
      if (idx < conditionOrder.length - 1) {
        allBlocks.push(makeBreak(idx + 1))
      }
    })

    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////// THANK YOU AND FEEDBACK  ////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


    var thank_you = makeTextScreen("<p> You've reached the end of the study. Thank you very much for participating!</p><br>" +
      "<p> Press the next button to read the feedback letter</p>");


    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////// CREATE TIMELINE AND RUN  //////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    var timeline = [].concat(
      age,
      sex,
      welcome,
      instructions,
      practiceTrials,
      start,
      allBlocks,
      thank_you
    )

    jsPsych.run(timeline)

///////////// FUNCTIONS ///////////

function saveData (path, name, data) {
    return new Promise((resolve, reject) => {
      var xhr = new XMLHttpRequest();

      xhr.onreadystatechange = function() {
        if (this.readyState !== 4) return;

        if (this.status >= 200 && this.status < 300) {
          resolve('file successfully saved')
        } else {
          reject(this.status)
        }
      };

      xhr.open('POST', "../write_data.php");
      xhr.setRequestHeader('Content-Type', 'application/json');
      xhr.timeout = 15000;
      xhr.ontimeout = function() { reject('timeout') };
      xhr.send(JSON.stringify({filepath: path, filename: name, filedata: data}));
    })
}
    // Equilateral triangle centred on its bounding box at (cx, cy).
    // ctx is the canvas 2D drawing context; direction: +1 = apex up, -1 = apex down.
    // axis: 'x' = horizontal axis, 'y' = vertical axis; angle in radians (0 = flat, as in a normal trial).
    // Rotation: about x, (x,y) -> (x, y cos a, z = y sin a); about y, (x,y) -> (x cos a, y, z = x sin a).
    // Perspective: each point is scaled by VIEW_DIST / (VIEW_DIST + z).
    // At angle = pi about x, an up triangle lands exactly on the down one; about y it is unchanged.
    function DrawTriangle(ctx, cx, cy, side, colour, direction, axis = 'x', angle = 0) {
      const h = side * Math.sqrt(3) / 2
      const verts = [
        [ 0,        -direction * h / 2],   // apex
        [-side / 2,  direction * h / 2],   // base left
        [ side / 2,  direction * h / 2],   // base right
      ]
      const c = Math.cos(angle), s = Math.sin(angle)
      ctx.beginPath()
      verts.forEach(function([x, y], k) {
        let z
        if (axis === 'x') { z = y * s; y = y * c }
        else              { z = x * s; x = x * c }
        const f = VIEW_DIST / (VIEW_DIST + z)
        const px = cx + x * f, py = cy + y * f
        if (k === 0) ctx.moveTo(px, py); else ctx.lineTo(px, py)
      })
      ctx.closePath()
      ctx.fillStyle = colour
      ctx.fill()
    }

    // practice = true adds the practice header above the triangle and the key reminder below the prompt
    function drawPrompt(ctx, promptY, practice = false) {
      ctx.fillStyle = "black"
      ctx.font = "28px sans-serif"
      ctx.textAlign = "center"
      ctx.fillText("Will the next triangle point up or down?", canvasCenterX, promptY)
      if (practice) {
        ctx.fillText("This is practice.", canvasCenterX, canvasCenterY - triangleHalfHeight - 60)
        ctx.font = "22px sans-serif"
        ctx.fillText("Indicate using the up and down arrow keys on your keyboard.", canvasCenterX, promptY + 40)
      }
    }

    // Inter-trial rotation, replacing the blank gap. No data.Condition, so filterCustom in on_finish drops these rows.
    function makeFlipTrial(fromDir, toDir, promptY, practice = false) {
      return {
        type: jsPsychCanvasKeyboardResponse,
        canvas_size: [canvasHeight, canvasWidth],
        choices: 'NO_KEYS',
        trial_duration: gap,
        stimulus: function(canvas) {
          const ctx = canvas.getContext('2d')
          const axis = (fromDir === toDir) ? 'y' : 'x'
          const t0 = performance.now()
          function frame(now) {
            if (!canvas.isConnected) return                  // trial ended and canvas removed: stop
            const p = Math.min((now - t0) / gap, 1)          // elapsed-time based, not frame-count based
            ctx.clearRect(0, 0, canvas.width, canvas.height) // transparent, so the grey body shows through
            DrawTriangle(ctx, canvasCenterX, canvasCenterY, triangleSideLength,
                         triangleColour, fromDir, axis, Math.PI * p)
            drawPrompt(ctx, promptY, practice)                // delete to hide the prompt during the flip
            if (p < 1) requestAnimationFrame(frame)
          }
          frame(t0)
        },
      }
    }
    </script>
  </body>
</html>
