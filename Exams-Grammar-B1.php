<?php
session_start();
$title = "A1 Grammar Test";

include "inc/function.php"; 
HTMLhead($title);           
displaynav();
?>

<body>
    <div class="container-training">
        <h1>A1 Grammar practice 1</h1>
        <p>grammar exam</p>

        <form id="quizForm">
            <div class="question">
                <p>1. John ... football at the moment.</p>
                <label><input type="radio" name="q1" value="play">play</label>
                <label><input type="radio" name="q1" value="plays">plays</label>
                <label><input type="radio" name="q1" value="am playing">am playing</label>
                <label><input type="radio" name="q1" value="is playing">is playing</label>
                <label><input type="radio" name="q1" value="are playing">are playing</label>

                <p>2. We often ... tests at our school.</p>
                <label><input type="radio" name="q2" value="write">write</label>
                <label><input type="radio" name="q2" value="writes">writes</label>
                <label><input type="radio" name="q2" value="am writing">am writing</label>
                <label><input type="radio" name="q2" value="is writing">is writing</label>
                <label><input type="radio" name="q2" value="are writing">are writing</label>

                <p>3. I ... to my teacher now.</p>
                <label><input type="radio" name="q3" value="talk">talk</label>
                <label><input type="radio" name="q3" value="talks">talks</label>
                <label><input type="radio" name="q3" value="am talking">am talking</label>
                <label><input type="radio" name="q3" value="is talking">is talking</label>
                <label><input type="radio" name="q3" value="are talking">are talking</label>

                <p>4. Look! Mandy and Susan ... a film on TV.</p>
                <label><input type="radio" name="q4" value="watch">watch</label>
                <label><input type="radio" name="q4" value="watches">watches</label>
                <label><input type="radio" name="q4" value="am watching">am watching</label>
                <label><input type="radio" name="q4" value="is watching">is watching</label>
                <label><input type="radio" name="q4" value="are watching">are watching</label>

                <p>5. Olivia ... her uncle every weekend.</p>
                <label><input type="radio" name="q5" value="visit">visit</label>
                <label><input type="radio" name="q5" value="visits">visits</label>
                <label><input type="radio" name="q5" value="am visiting">am visiting</label>
                <label><input type="radio" name="q5" value="is visiting">is visiting</label>
                <label><input type="radio" name="q5" value="are visiting">are visiting</label>

                <p>6. Now the sun ...</p>
                <label><input type="radio" name="q6" value="shine">shine</label>
                <label><input type="radio" name="q6" value="shines">shines</label>
                <label><input type="radio" name="q6" value="am shining">am shining</label>
                <label><input type="radio" name="q6" value="is shining">is shining</label>
                <label><input type="radio" name="q6" value="are shining">are shining</label>

                <p>7. They sometimes ... poems in the lessons.</p>
                <label><input type="radio" name="q7" value="read">read</label>
                <label><input type="radio" name="q7" value="reads">reads</label>
                <label><input type="radio" name="q7" value="am reading">am reading</label>
                <label><input type="radio" name="q7" value="is reading">is reading</label>
                <label><input type="radio" name="q7" value="are reading">are reading</label>

                <p>8. Listen! The band ... the new guitar.</p>
                <label><input type="radio" name="q8" value="test">test</label>
                <label><input type="radio" name="q8" value="tests">tests</label>
                <label><input type="radio" name="q8" value="am testing">am testing</label>
                <label><input type="radio" name="q8" value="is testing">is testing</label>
                <label><input type="radio" name="q8" value="are testing">are testing</label>

                <p>9. First I ..., then I dress.</p>
                <label><input type="radio" name="q9" value="wash">wash</label>
                <label><input type="radio" name="q9" value="washes">washes</label>
                <label><input type="radio" name="q9" value="am washing">am washing</label>
                <label><input type="radio" name="q9" value="is washing">is washing</label>
                <label><input type="radio" name="q9" value="are washing">are washing</label>

                <p>10. Every morning my mother ... up at 6 o'clock.</p>
                <label><input type="radio" name="q10" value="get">get</label>
                <label><input type="radio" name="q10" value="gets">gets</label>
                <label><input type="radio" name="q10" value="am getting">am getting</label>
                <label><input type="radio" name="q10" value="is getting">is getting</label>
                <label><input type="radio" name="q10" value="are getting">are getting</label>
            </div>

            <button type="button" onclick="checkAnswers()">Check Answers</button>
            <div id="result" style="margin-top: 20px; font-weight: bold;"></div>
        </form>
    </div>

    <script>
    function checkAnswers() {
        const correctAnswers = {
            q1: "is playing",
            q2: "write",
            q3: "am talking",
            q4: "are watching",
            q5: "visits",
            q6: "is shining",
            q7: "read",
            q8: "is testing",
            q9: "wash",
            q10: "gets"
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

        // Score opslaan (optioneel)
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
