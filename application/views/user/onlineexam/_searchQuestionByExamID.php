<?php
if ($question_status == 0) {
    if (empty($questions)) {
        ?>
        <div class="alert alter-info"><?php echo $this->lang->line('no_question_found_please_contact_to_administrator'); ?></div>
        <?php
} else {
        ?>
        <style>
            /* Scoped CSS for the Exam UI */
            #jee-exam-container {
                font-family: Arial, sans-serif;
                background-color: #f5f5f5;
                margin: -15px; /* offset modal padding if any */
            }
            #jee-exam-container * {
                box-sizing: border-box;
            }
            .jee-header {
                background-color: #f7941d;
                color: white;
                padding: 10px 20px;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .jee-header-left { display: flex; align-items: center; gap: 15px; }
            .jee-header-title { font-size: 20px; font-weight: bold; margin-right: 20px; }
            .jee-subject-tabs { display: flex; gap: 5px; }
            .jee-subject-tab {
                background-color: #2e86c1; color: white; border: none; padding: 8px 15px;
                cursor: pointer; font-weight: bold; border-radius: 3px;
            }
            .jee-subject-tab.active { background-color: #1a5276; }
            .jee-header-center { display: flex; flex-direction: column; align-items: center; }
            .jee-download-btn {
                background-color: #2e86c1; color: white; border: none; padding: 5px 15px;
                cursor: pointer; margin-top: 5px; border-radius: 3px; font-weight: bold;
            }
            .jee-header-right { display: flex; align-items: center; gap: 10px; }
            .jee-language-select { padding: 5px; color: black; }
            
            .jee-main { display: flex; min-height: 500px; background: white; border: 1px solid #ccc; margin-top: 5px; }
            .jee-left-panel { flex: 1; display: flex; flex-direction: column; border-right: 1px solid #ccc; }
            .jee-question-header { padding: 15px; border-bottom: 1px solid #ccc; font-weight: bold; display: flex; justify-content: space-between; }
            .jee-question-content { padding: 20px; flex: 1; overflow-y: auto; font-size: 16px; line-height: 1.5; }
            .jee-action-buttons { padding: 15px; border-top: 1px solid #ccc; display: flex; flex-wrap: wrap; gap: 10px; }
            .jee-btn { padding: 8px 15px; border: none; color: white; font-weight: bold; cursor: pointer; border-radius: 3px; font-size: 12px; }
            .jee-btn-save-next { background-color: #4CAF50; }
            .jee-btn-save-review { background-color: #f0ad4e; }
            .jee-btn-clear { background-color: #fff; color: #333; border: 1px solid #ccc; }
            .jee-btn-review-next { background-color: #337ab7; }
            .jee-footer-buttons { padding: 10px 15px; background-color: #f9f9f9; border-top: 1px solid #ccc; display: flex; justify-content: space-between; }
            .jee-btn-nav { padding: 8px 15px; background-color: #fff; border: 1px solid #ccc; cursor: pointer; }
            .jee-btn-submit { background-color: #5cb85c; color: white; border: none; padding: 8px 20px; cursor: pointer; font-weight: bold; border-radius: 3px; }
            
            .jee-right-panel { width: 350px; display: flex; flex-direction: column; background-color: #f9f9f9; }
            .jee-status-legends { padding: 15px; display: grid; grid-template-columns: 1fr 1fr; gap: 10px; font-size: 12px; border-bottom: 1px solid #ccc; }
            .jee-legend-item { display: flex; align-items: center; gap: 8px; }
            .jee-icon { width: 30px; height: 30px; display: flex; justify-content: center; align-items: center; color: white; font-weight: bold; }
            .jee-icon.not-visited { background-color: #e0e0e0; color: #333; border-radius: 3px; border: 1px solid #ccc; }
            .jee-icon.not-answered { background-color: #d9534f; clip-path: polygon(0 0, 100% 0, 100% 70%, 50% 100%, 0 70%); }
            .jee-icon.answered { background-color: #5cb85c; clip-path: polygon(0 0, 100% 0, 100% 70%, 50% 100%, 0 70%); }
            .jee-icon.marked { background-color: #5bc0de; border-radius: 50%; }
            .jee-icon.marked-answered { background-color: #5bc0de; border-radius: 50%; position: relative; }
            .jee-icon.marked-answered::after { content: ''; position: absolute; bottom: 2px; right: 2px; width: 8px; height: 8px; background-color: #5cb85c; border-radius: 50%; }
            
            .jee-question-palette { padding: 15px; flex: 1; overflow-y: auto; }
            .jee-palette-title { background-color: #337ab7; color: white; padding: 8px; font-weight: bold; margin-bottom: 10px; }
            .jee-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; }
            .jee-grid-item { display: flex; justify-content: center; align-items: center; height: 40px; background-color: #e0e0e0; border: 1px solid #ccc; border-radius: 3px; cursor: pointer; font-weight: bold; }
            .jee-grid-item.active-question { border: 2px solid #000; box-shadow: 0 0 5px rgba(0,0,0,0.5); }
            
            /* Add palette status colors to grid */
            .jee-grid-item.st-not-answered { background-color: #d9534f; color: white; border-radius: 5px; clip-path: polygon(0 0, 100% 0, 100% 70%, 50% 100%, 0 70%); border: none; }
            .jee-grid-item.st-answered { background-color: #5cb85c; color: white; border-radius: 5px; clip-path: polygon(0 0, 100% 0, 100% 70%, 50% 100%, 0 70%); border: none; }
            .jee-grid-item.st-marked { background-color: #5bc0de; color: white; border-radius: 50%; border: none; }
            .jee-grid-item.st-marked-answered { background-color: #5bc0de; color: white; border-radius: 50%; border: none; position: relative; }
            .jee-grid-item.st-marked-answered::after { content: ''; position: absolute; bottom: 2px; right: 2px; width: 8px; height: 8px; background-color: #5cb85c; border-radius: 50%; }

            .jee-question-block { display: none; }
            .jee-question-block.active { display: block; }
            
            .jee-radiocontainer { margin-top: 15px; }
            .jee-radiocontainer label { display: block; margin-bottom: 10px; font-weight: normal; }
        </style>

        <div id="jee-exam-container">
            <header class="jee-header">
                <div class="jee-header-left">
                    <div class="jee-header-title">EXAM</div>
                    <div class="jee-subject-tabs">
                        <button type="button" class="jee-subject-tab active">All Subjects</button>
                    </div>
                </div>
                <div class="jee-header-center">
                    <span style="font-size: 12px;">DOWNLOAD PAPER IN:</span>
                    <button type="button" class="jee-download-btn">⬇ DOWNLOAD</button>
                </div>
                <div class="jee-header-right">
                    <span style="font-size: 12px;">Paper Language:</span>
                    <select class="jee-language-select">
                        <option>English</option>
                    </select>
                </div>
            </header>

            <div class="jee-main">
                <!-- Left Panel -->
                <div class="jee-left-panel">
                    <input type="hidden" name="onlineexam_student_id" value="<?php echo $onlineexam_student_id->id; ?>">
                    <input type="hidden" name="is_quiz" value="<?php echo $exam->is_quiz; ?>">
                    
                    <div class="jee-question-header">
                        <span id="jee-current-q-label">Question 1:</span>
                        <span style="color: #2e86c1; cursor: pointer; font-size: 20px;">⬇</span>
                    </div>
                    
                    <div class="jee-question-content" id="jee-questions-wrapper">
                        <?php
                        $counter = 1;
                        foreach ($questions as $question_key => $question_value) {
                        ?>
                            <div class="jee-question-block <?php echo ($counter == 1) ? 'active' : ''; ?>" id="jee-question-<?php echo $counter; ?>" data-qnum="<?php echo $counter; ?>">
                                <input type="hidden" name="total_rows[]" value="<?php echo $counter; ?>">
                                <input type="hidden" name="question_id_<?php echo $counter; ?>" value="<?php echo $question_value->id; ?>">
                                <input type="hidden" name="question_type_<?php echo $counter; ?>" value="<?php echo $question_value->question_type; ?>">
                                
                                <div class="text-right" style="margin-bottom: 10px;">
                                    <?php
                                    if ($exam->is_marks_display && $exam->is_neg_marking) {
                                        echo "<span class='ques_marks text text-danger valign-sub'>(" . $this->lang->line('marks') . ": " . $question_value->marks . ", " . $this->lang->line('negative_marks') . ": " . $question_value->neg_marks . ")</span>";
                                    } elseif ($exam->is_marks_display && !$exam->is_neg_marking) {
                                        echo "<span class='ques_marks text text-danger valign-sub'>(" . $this->lang->line('marks') . ": " . $question_value->marks . ")</span>";
                                    } elseif (!$exam->is_marks_display && $exam->is_neg_marking) {
                                        echo "<span class='ques_marks text text-danger valign-sub'>(" . $this->lang->line('negative_marks') . ": " . $question_value->neg_marks . ")</span>";
                                    }
                                    ?>
                                </div>

                                <div><?php echo $question_value->question; ?></div>

                                <div class="jee-radiocontainer">
                                    <?php
                                    $question_display = true;
                                    if ($question_value->question_type == "singlechoice" || $question_value->question_type == "") {
                                        foreach ($questionOpt as $question_opt_key => $question_opt_value) {
                                            if ($question_value->{$question_opt_key} != "") {
                                                ?>
                                                <label>
                                                    <input type="radio" class="jee-input-resp" name="radio<?php echo $counter; ?>" value="<?php echo $question_opt_key; ?>" autocomplete="off"> <?php echo $question_value->{$question_opt_key}; ?>
                                                </label>
                                                <?php
                                            }
                                        }
                                    } elseif ($question_value->question_type == "true_false") {
                                        ?>
                                        <label><input type="radio" class="jee-input-resp" name="radio<?php echo $counter; ?>" value="true" autocomplete="off"> <?php echo $this->lang->line('true'); ?></label>
                                        <label><input type="radio" class="jee-input-resp" name="radio<?php echo $counter; ?>" value="false" autocomplete="off"> <?php echo $this->lang->line('false'); ?></label>
                                        <?php
                                    } elseif ($question_value->question_type == "multichoice") {
                                        foreach ($questionOpt as $question_opt_key => $question_opt_value) {
                                            if ($question_value->{$question_opt_key} != "") {
                                                ?>
                                                <label>
                                                    <input type="checkbox" class="jee-input-resp" name="checkbox<?php echo $counter; ?>[]" value="<?php echo $question_opt_key; ?>" autocomplete="off"> <?php echo $question_value->{$question_opt_key}; ?>
                                                </label>
                                                <?php
                                            }
                                        }
                                    } elseif ($question_value->question_type == "descriptive") {
                                        ?>
                                        <div class="form-group">
                                            <span for="attachment<?php echo $counter; ?>"><?php echo $this->lang->line('attachment'); ?></span>
                                            <input type="file" class="filestyle form-control exam_attachment jee-input-resp" name="attachment<?php echo $counter; ?>" id="attachment<?php echo $counter; ?>">
                                        </div>
                                        <div class="form-group">
                                            <span for="answer"><?php echo $this->lang->line('answer') ?>: </span>
                                            <textarea class="form-control jee-input-resp" rows="5" id="answer_<?php echo $counter; ?>" name="answer<?php echo $counter; ?>"></textarea>
                                        </div>
                                        <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        <?php
                            $counter++;
                        }
                        ?>
                    </div>

                    <div class="jee-action-buttons">
                        <button type="button" class="jee-btn jee-btn-save-next" id="jee-btn-save-next">SAVE & NEXT</button>
                        <button type="button" class="jee-btn jee-btn-save-review" id="jee-btn-save-review">SAVE & MARK FOR REVIEW</button>
                        <button type="button" class="jee-btn jee-btn-clear" id="jee-btn-clear">CLEAR RESPONSE</button>
                        <button type="button" class="jee-btn jee-btn-review-next" id="jee-btn-review-next">MARK FOR REVIEW & NEXT</button>
                    </div>
                    
                    <div class="jee-footer-buttons">
                        <div>
                            <button type="button" class="jee-btn-nav" id="jee-btn-back"><< BACK</button>
                            <button type="button" class="jee-btn-nav" id="jee-btn-next">NEXT >></button>
                        </div>
                        <!-- Original submit logic is handled by a button outside, but we can put one here to trigger the form -->
                        <button type="button" class="jee-btn-submit" onclick="$('form#onlineexamform').submit();">SUBMIT</button>
                    </div>
                </div>

                <!-- Right Panel -->
                <div class="jee-right-panel">
                    <div class="jee-status-legends">
                        <div class="jee-legend-item">
                            <div class="jee-icon not-visited" id="count-not-visited">0</div>
                            <span>Not Visited</span>
                        </div>
                        <div class="jee-legend-item">
                            <div class="jee-icon not-answered" id="count-not-answered">0</div>
                            <span>Not Answered</span>
                        </div>
                        <div class="jee-legend-item">
                            <div class="jee-icon answered" id="count-answered">0</div>
                            <span>Answered</span>
                        </div>
                        <div class="jee-legend-item">
                            <div class="jee-icon marked" id="count-marked">0</div>
                            <span>Marked for Review</span>
                        </div>
                        <div class="jee-legend-item" style="grid-column: span 2;">
                            <div class="jee-icon marked-answered" id="count-marked-answered">0</div>
                            <span>Answered & Marked for Review</span>
                        </div>
                    </div>

                    <div class="jee-question-palette">
                        <div class="jee-palette-title">Question Palette</div>
                        <div class="jee-grid" id="jee-paletteGrid">
                            <?php
                            $q_count = count($questions);
                            for ($i = 1; $i <= $q_count; $i++) {
                                $num = $i < 10 ? '0' . $i : $i;
                                $activeCls = ($i == 1) ? 'active-question' : '';
                                echo '<div class="jee-grid-item not-visited '.$activeCls.'" data-qbtn="'.$i.'">'.$num.'</div>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
        $(document).ready(function() {
            let totalQuestions = <?php echo count($questions); ?>;
            let currentQ = 1;
            
            // Initial counts
            let counts = {
                notVisited: totalQuestions - 1,
                notAnswered: 1, // first question is opened, so not answered initially
                answered: 0,
                marked: 0,
                markedAnswered: 0
            };
            
            // Mark Q1 as not-answered initially
            $(`.jee-grid-item[data-qbtn='1']`).removeClass('not-visited').addClass('st-not-answered');
            updateCountsUI();

            function updateCountsUI() {
                counts.notVisited = $('.jee-grid-item.not-visited').length;
                counts.notAnswered = $('.jee-grid-item.st-not-answered').length;
                counts.answered = $('.jee-grid-item.st-answered').length;
                counts.marked = $('.jee-grid-item.st-marked').length;
                counts.markedAnswered = $('.jee-grid-item.st-marked-answered').length;
                
                $('#count-not-visited').text(counts.notVisited);
                $('#count-not-answered').text(counts.notAnswered);
                $('#count-answered').text(counts.answered);
                $('#count-marked').text(counts.marked);
                $('#count-marked-answered').text(counts.markedAnswered);
            }

            function showQuestion(qNum) {
                $('.jee-question-block').removeClass('active');
                $('#jee-question-' + qNum).addClass('active');
                $('#jee-current-q-label').text('Question ' + qNum + ':');
                
                $('.jee-grid-item').removeClass('active-question');
                let palBtn = $(`.jee-grid-item[data-qbtn='${qNum}']`);
                palBtn.addClass('active-question');
                
                // If it was not visited, it becomes not answered
                if (palBtn.hasClass('not-visited')) {
                    palBtn.removeClass('not-visited').addClass('st-not-answered');
                }
                
                currentQ = parseInt(qNum);
                updateCountsUI();
            }

            function isCurrentAnswered() {
                let currentBlock = $('#jee-question-' + currentQ);
                let isAnswered = false;
                
                // Check radios/checkboxes
                if (currentBlock.find('input[type="radio"]:checked, input[type="checkbox"]:checked').length > 0) {
                    isAnswered = true;
                }
                // Check text/file inputs (for descriptive)
                currentBlock.find('input[type="file"], textarea').each(function() {
                    if ($(this).val().trim() !== "") {
                        isAnswered = true;
                    }
                });
                return isAnswered;
            }

            function setStatus(statusClass) {
                let palBtn = $(`.jee-grid-item[data-qbtn='${currentQ}']`);
                palBtn.removeClass('not-visited st-not-answered st-answered st-marked st-marked-answered');
                palBtn.addClass(statusClass);
            }

            function goNext() {
                if (currentQ < totalQuestions) {
                    showQuestion(currentQ + 1);
                } else {
                    // Loop back or do nothing, maybe go to 1
                    showQuestion(1);
                }
            }

            // Click palette
            $('.jee-grid-item').on('click', function() {
                let q = $(this).attr('data-qbtn');
                showQuestion(q);
            });

            // Save & Next
            $('#jee-btn-save-next').on('click', function() {
                if (isCurrentAnswered()) {
                    setStatus('st-answered');
                } else {
                    setStatus('st-not-answered'); // technically they didn't answer
                }
                goNext();
            });

            // Save & Mark for Review
            $('#jee-btn-save-review').on('click', function() {
                if (isCurrentAnswered()) {
                    setStatus('st-marked-answered');
                } else {
                    // if not answered but they clicked save & mark, it's just marked
                    setStatus('st-marked');
                }
                goNext();
            });

            // Mark for Review & Next
            $('#jee-btn-review-next').on('click', function() {
                setStatus('st-marked');
                goNext();
            });

            // Clear Response
            $('#jee-btn-clear').on('click', function() {
                let currentBlock = $('#jee-question-' + currentQ);
                currentBlock.find('input[type="radio"], input[type="checkbox"]').prop('checked', false);
                currentBlock.find('input[type="file"], textarea').val('');
                setStatus('st-not-answered');
                updateCountsUI();
            });

            // Next / Back
            $('#jee-btn-next').on('click', function() {
                goNext();
            });
            $('#jee-btn-back').on('click', function() {
                if (currentQ > 1) {
                    showQuestion(currentQ - 1);
                }
            });

            if (window.MathJax && window.MathJax.Hub) {
                MathJax.Hub.Queue(["Typeset", MathJax.Hub]);
            }
        });
        </script>
        <script type="text/x-mathjax-config">
          MathJax.Hub.Config({
            tex2jax: {
              inlineMath: [['$','$'], ['\\(','\\)']],
              displayMath: [['$$','$$'], ['\\[','\\]']],
              processEscapes: true,
              processEnvironments: true
            }
          });
        </script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.7/MathJax.js?config=TeX-MML-AM_CHTML"></script>
        <script type="text/javascript">
            if (window.MathJax && window.MathJax.Hub) {
                MathJax.Hub.Queue(["Typeset", MathJax.Hub]);
            }
        </script>
        <?php
}
} else {
    ?>
    <div class="alert alert-danger">
        <?php echo $this->lang->line('you_have_reached_total_attemps_or_exam_date_passed_please_contact_to_administrator'); ?>
    </div>
    <?php
}
?>