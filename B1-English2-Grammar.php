<!-- klaar met deze pagin  -->
<?php
session_start();
$title = "B1 Grammar Test";

include "inc/function.php";
HTMLhead($title);
displaynav();
?>

<body>
    <div class="container-training">
        <h1>B1 Grammar practice 1</h1>
        <p>Choose the present simple or present continuous to complete the sentences below.</p>
        <form id="quizForm">
            <div class="question">
                <p>1. We A:... to the cinema tonight. B:... to the cinema?</p>
                <p>A:</p>
                <label><input type="radio" name="q1a" value="are going">are going</label>
                <label><input type="radio" name="q1a" value="go">go</label>

                <p>B:</p>
                <label><input type="radio" name="q1b" value="Do you often go">Do you often go</label>
                <label><input type="radio" name="q1b" value="Are you often going">Are you often going</label>
            </div>

            <div class="question">
                <p>2. What time A:... this afternoon? I don't know. We B:... tomorrow.</p>
                <p>A:</p>
                <label><input type="radio" name="q2a" value="does the train leave">does the train leave</label>
                <label><input type="radio" name="q2a" value="is the train leaving">is the train leaving</label>

                <p>B:</p>
                <label><input type="radio" name="q2b" value="leave">leave</label>
                <label><input type="radio" name="q2b" value="are leaving">are leaving</label>
            </div>

            <div class="question">
                <p>3. A:... ? B: Yes, but I ... to quit.</p>
                <p>A:</p>
                <label><input type="radio" name="q3a" value="Are you smoking">Are you smoking</label>
                <label><input type="radio" name="q3a" value="Do you smoke">Do you smoke</label>

                <p>B:</p>
                <label><input type="radio" name="q3b" value="try">try</label>
                <label><input type="radio" name="q3b" value="'m trying">I'm trying</label>
            </div>

            <div class="question">
                <p>4. I A:... on holiday two or three times a year. That's great! And where B:... this year?</p>
                <p>A:</p>
                <label><input type="radio" name="q4a" value="go">go</label>
                <label><input type="radio" name="q4a" value="'m going">I'm going</label>

                <p>B:</p>
                <label><input type="radio" name="q4b" value="do you go">do you go</label>
                <label><input type="radio" name="q4b" value="are you going">are you going</label>
            </div>

            <div class="question">
                <p>5. I think it's better to stay. It A:... and we B:... an umbrella.</p>
                <p>A:</p>
                <label><input type="radio" name="q5a" value="'s raining">'s raining</label>
                <label><input type="radio" name="q5a" value="rains">rains</label>

                <p>B:</p>
                <label><input type="radio" name="q5b" value="don't have">don't have</label>
                <label><input type="radio" name="q5b" value="aren't having">aren't having</label>
            </div>

            <div class="question">
                <p>6. Children A:... more and more dependent on mobile phones. Yes, they B:... their imagination anymore.</p>
                <p>A:</p>
                <label><input type="radio" name="q6a" value="become">become</label>
                <label><input type="radio" name="q6a" value="are becoming">are becoming</label>

                <p>B:</p>
                <label><input type="radio" name="q6b" value="aren't using">aren't using</label>
                <label><input type="radio" name="q6b" value="don't use">don't use</label>
            </div>

            <div class="question">
                <p>7. I A:... an article about the myth that says that we B:... 10% of our brains.</p>
                <p>A:</p>
                <label><input type="radio" name="q7a" value="'m writing">I'm writing</label>
                <label><input type="radio" name="q7a" value="write">write</label>

                <p>B:</p>
                <label><input type="radio" name="q7b" value="only use">only use</label>
                <label><input type="radio" name="q7b" value="are only using">are only using</label>
            </div>

            <div class="question">
                <p>8. I A:... of quitting my job. B:... it is a good idea?</p>
                <p>A:</p>
                <label><input type="radio" name="q8a" value="'m thinking">I'm thinking</label>
                <label><input type="radio" name="q8a" value="think">think</label>

                <p>B:</p>
                <label><input type="radio" name="q8b" value="Do you think">Do you think</label>
                <label><input type="radio" name="q8b" value="Are you thinking">Are you thinking</label>
            </div>

            <div class="question">
                <p>9. Who is that man? Why A:... at us? What B:...?</p>
                <p>A:</p>
                <label><input type="radio" name="q9a" value="is he looking">is he looking</label>
                <label><input type="radio" name="q9a" value="does he look">does he look</label>

                <p>B:</p>
                <label><input type="radio" name="q9b" value="is he wanting">is he wanting</label>
                <label><input type="radio" name="q9b" value="does he want">does he want</label>
                <label><input type="radio" name="q9b" value="he wants">he wants</label>
            </div>

            <div class="question">
                <p>10. A: Tomorrow I A:... my doctor in the morning. B: Isn't your doctor that woman I B:... over there?</p>
                <p>A:</p>
                <label><input type="radio" name="q10a" value="see">see</label>
                <label><input type="radio" name="q10a" value="'m seeing">I'm seeing</label>

                <p>B:</p>
                <label><input type="radio" name="q10b" value="see">see</label>
                <label><input type="radio" name="q10b" value="'m seeing">I'm seeing</label>
            </div>

            <button type="button" onclick="checkAnswers()" class="button">Check answers</button>
        </form>

        <div id="result"></div>
<div class="button-container">
        <a href="B1-English1-Grammar.php"><button type="button" class="button2" >1</button></a>
        <a href="B1-English3-Grammar.php"><button type="button" class="button2">3</button></a>
        </div>
    </div>

<script>
function checkAnswers() {
    const correctAnswers = {
        q1a: "are going",
        q1b: "Do you often go",
        q2a: "does the train leave",
        q2b: "are leaving",
        q3a: "Are you smoking",
        q3b: "'m trying",
        q4a: "go",
        q4b: "are you going",
        q5a: "'s raining",
        q5b: "don't have",
        q6a: "are becoming",
        q6b: "don't use",
        q7a: "'m writing",
        q7b: "only use",
        q8a: "'m thinking",
        q8b: "Do you think",
        q9a: "is he looking",
        q9b: "does he want",
        q10a: "see",
        q10b: "see"
    };

    let score = 0;
    let total = Object.keys(correctAnswers).length;

    for (let key in correctAnswers) {
        const radios = document.getElementsByName(key);
        for (let radio of radios) {
            if (radio.checked) {
                if (radio.value === correctAnswers[key]) {
                    score++;
                }
                break;
            }
        }
    }

    document.getElementById("result").textContent = `You got ${score} out of ${total} correct.`;

    fetch("score_opslaan.php", {
  method: "POST",
  headers: {
    "Content-Type": "application/json"
  },
  body: JSON.stringify({
    name: "B1 Grammar Test",
    subject: "English Grammar",
    score: score,
    date: new Date().toISOString().split('T')[0]
  })
})
.then(response => response.text())
.then(data => console.log("Score opgeslagen:", data))
.catch(error => console.error("Fout bij verzenden:", error));

}
</script>
<?php HTMLfooter(); ?>
</body>
