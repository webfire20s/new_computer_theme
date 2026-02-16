<?php
require_once 'includes/config.php';

$return = ['status' => false, 'data' => []];

$post = $_POST;
$get = $_GET;
$data = [];

if (isset($get['status'])) {
    switch ($get['status']) {
        case 'students_exam_list':
            $records = $con->query("SELECT *, es.id as student_exam_id, s.name as student_name FROM exams_by_students as es, students as s, courses as c, exams as e WHERE es.student_id = s.id and es.exam_id = e.id and es.course_id = c.id");
            if ($records->num_rows) {
                while ($row = $records->fetch_assoc()) {
                    $data[] = $row;
                }
            }
            $return['data'] = $data;
            break;
        case 'exam_list':
            $records = $con->query("SELECT exams.*, courses.course_name FROM exams, courses WHERE courses.id = exams.course_id");
            if ($records->num_rows) {
                while ($row = $records->fetch_assoc()) {
                    $data[] = $row;
                }
            }
            $return['data'] = $data;
            break;
        case 'question_list':
            // Using prepared-like escaping for basic safety
            $exam_id = mysqli_real_escape_string($con, $get['exam_id']);
            $records = $con->query("SELECT * FROM exam_questions WHERE exam_id = '$exam_id'");
            if ($records->num_rows) {
                while ($row = $records->fetch_assoc()) {
                    $data[] = $row;
                }
            }
            $return['data'] = $data;
            break;
    }
}

if (isset($post['status'])) {
    switch ($post['status']) {
        case 'set-exam-schedule':
            $con->query("UPDATE `exams` SET `start` = '" . $post['start'] . "', end = '" . $post['end'] . "' WHERE `exams`.`id` = '" . $post['id'] . "' ");
            $return['status'] = true;
            break;
        
        case 'check_answers':
            $allAnswerSHeet = json_decode($_POST['ques_ans']);
            extract($_POST);
            if ($ttl_attempts = sizeof($allAnswerSHeet)) {
                $ttl = 0;
                foreach ($allAnswerSHeet as $queAns) {
                    $ans_id = $queAns[1];
                    $que_id = $queAns[0];
                    $query = $con->query("SELECT * FROM exam_question_answers_list where id = '$ans_id' and question_id = '$que_id' and is_right_answer = '1' ");
                    if ($query->num_rows) $ttl++;
                }
                $time = time();
                $return['status'] = true;
                $con->query("INSERT INTO `exams_by_students` (`id`, `time`, `exam_id`, `course_id`, `student_id`, `ttl_attempts`, `max_marks`, `total`,`nextTabsOpen`) VALUES (NULL, '$time', '$exam_id', '$course_id', '$student_id', '$ttl_attempts', '$max_marks', '$ttl','$nextTabsOpen')");
                $return['url'] = BASE_URL . 'view-result.php?result_id=' . base64_encode($con->insert_id);
                $return['ttl']  = $ttl;
            } else {
                $return['html'] = 'Please Select Answers.';
            }
            break;

        case 'delete_question':
            $q_id = mysqli_real_escape_string($con, $post['question_id']);
            $con->query("DELETE FROM `exam_questions` WHERE `id` = '$q_id'");
            $con->query("DELETE FROM `exam_question_answers_list` WHERE `question_id` = '$q_id'");
            $return['status'] = true;
            break;

        case 'get_answer':
            $q_id = mysqli_real_escape_string($con, $post['question_id']);
            $question = $con->query("SELECT * FROM exam_question_answers_list WHERE question_id = '$q_id' ");
            if ($question->num_rows) {
                $html = '<div class="answer-preview-wrapper">';
                while ($row = $question->fetch_assoc()) {
                    // Modern Duralux Soft Alert styles
                    $alertClass = $row['is_right_answer'] ? 'alert-soft-success' : 'alert-soft-secondary';
                    $icon = $row['is_right_answer'] ? 'feather-check-circle' : 'feather-circle';
                    $textColor = $row['is_right_answer'] ? 'text-success' : 'text-muted';
                    
                    $html .= '
                    <div class="alert ' . $alertClass . ' d-flex align-items-center p-2 mb-2" role="alert">
                        <i class="' . $icon . ' ' . $textColor . ' me-3 fs-6"></i>
                        <div class="fw-medium ' . $textColor . '">
                            ' . htmlspecialchars($row['answer']) . '
                        </div>
                    </div>';
                }
                $html .= '</div>';
                $return['html'] = $html;
            } else {
                $return['html'] = '<div class="alert alert-soft-danger">No answers found for this question.</div>';
            }
            break;

        case 'add_question':
            $exam_id = mysqli_real_escape_string($con, $post['exam_id']);
            $question_text = mysqli_real_escape_string($con, $post['question']);
            
            $con->query("INSERT INTO `exam_questions` (`exam_id`, `question`) VALUES ('$exam_id', '$question_text')");
            $question_id = $con->insert_id;
            
            if (isset($post['answer']) && count($post['answer'])) {
                foreach ($post['answer'] as $index => $answer) {
                    $isRightAnswer = ($post['right_answer'] == $index) ? 1 : 0;
                    $clean_answer = mysqli_real_escape_string($con, $answer);
                    $con->query("INSERT INTO `exam_question_answers_list` (`question_id`, `answer`, `is_right_answer`, `exam_id`) VALUES ('$question_id', '$clean_answer', '$isRightAnswer', '$exam_id')");
                }
            }
            $return['status'] = true;
            break;
    }
}

header('Content-Type: application/json');
echo json_encode($return);