<?php
function totalQuestions($pdo){
    $query = query($pdo, 'SELECT COUNT(*) FROM question');
    $row = $query->fetch();
    return $row[0];
}
function totalMessages($pdo){
    $query = query($pdo, 'SELECT COUNT(*) FROM message');
    $row = $query->fetch();
    return $row[0];
}
function totalUsers($pdo){
    $query = query($pdo, 'SELECT COUNT(*) FROM user');
    $row = $query->fetch();
    return $row[0];
}
function totalModules($pdo){
    $query = query($pdo, 'SELECT COUNT(*) FROM module');
    $row = $query->fetch();
    return $row[0];
}
function query($pdo, $sql, $parameters = []){
    $query = $pdo->prepare($sql);
    $query->execute($parameters);
    return $query;
}
function getQuestion($pdo, $id){
    $parameters = [':id' => $id];
    $query = query($pdo, 'SELECT * FROM question WHERE id = :id', $parameters);
    return $query->fetch();
}
function getUser($pdo, $id){
    $parameters = [':id' => $id];
    $query = query($pdo, 'SELECT * FROM user WHERE id = :id', $parameters);
    return $query->fetch();
}
function getModule($pdo, $id){
    $parameters = [':id' => $id];
    $query = query($pdo, 'SELECT * FROM module WHERE id = :id', $parameters);
    return $query->fetch();
}
function getContactMessage($pdo, $id){
    $parameters = [':id' => $id];
    $query = query($pdo, 'SELECT * FROM message WHERE id = :id', $parameters);
    return $query->fetch();
}
function updateQuestion($pdo, $id, $text, $image, $userid, $moduleid) {
    $query = 'UPDATE question SET text = :text, image = :image, userid = :userid, moduleid = :moduleid WHERE id = :id';
    $parameters = [':text' => $text, ':image' => $image, ':userid' => $userid, ':moduleid' => $moduleid, ':id' => $id];
    query($pdo, $query, $parameters);
}
function updateUser($pdo, $id, $name, $email) {
    $query = 'UPDATE user SET name = :name, email = :email WHERE id = :id';
    $parameters = [':name' => $name, ':email' => $email, ':id' => $id];
    query($pdo, $query, $parameters);
}
function updateModule($pdo, $id, $modulename) {
    $query = 'UPDATE module SET modulename = :modulename WHERE id = :id';
    $parameters = [':modulename' => $modulename, ':id' => $id];
    query($pdo, $query, $parameters);
}
function deleteQuestion($pdo, $id){
    $parameters = [':id' => $id];
    query($pdo, 'DELETE FROM question WHERE id = :id', $parameters);
}
function deleteMessage($pdo, $id){
    $parameters = [':id' => $id];
    query($pdo, 'DELETE FROM message WHERE id = :id', $parameters);
}
function deleteUser($pdo, $id){
    $parameters = [':id' => $id];
    query($pdo, 'DELETE FROM user WHERE id = :id', $parameters);
}
function deleteModule($pdo, $id){
    $parameters = [':id' => $id];
    query($pdo, 'DELETE FROM module WHERE id = :id', $parameters);
}
function insertQuestion($pdo, $text, $image, $userid, $moduleid) {
    $query = 'INSERT INTO question (text, date, image, userid, moduleid)
              VALUES (:text, CURDATE(), :image, :userid, :moduleid)';
    $parameters = [':text' => $text, ':image' => $image . '.jpg', ':userid' => $userid, ':moduleid' => $moduleid];
    query($pdo, $query, $parameters);
}
function insertMessage($pdo, $messagetext) {
    $query = 'INSERT INTO message (messagetext)
              VALUES (:messagetext)';
    $parameters = [':messagetext' => $messagetext];
    query($pdo, $query, $parameters);
}
function insertUser($pdo, $name, $email) {
    $query = 'INSERT INTO user (name, email)
              VALUES (:name, :email)';
    $parameters = [':name' => $name, ':email' => $email];
    query($pdo, $query, $parameters);
}
function insertModule($pdo, $modulename) {
    $query = 'INSERT INTO module (modulename)
              VALUES (:modulename)';
    $parameters = [':modulename' => $modulename];
    query($pdo, $query, $parameters);
}
function allUsers($pdo) {
    $users = query($pdo, 'SELECT * FROM user');
    return $users->fetchAll();
}
function allModules($pdo) {
    $modules = query($pdo, 'SELECT * FROM module');
    return $modules->fetchAll();
}
function allQuestions($pdo) {
    $questions = query($pdo, 'SELECT question.id, text, `name`, email, modulename, image FROM question
    INNER JOIN user ON userid = user.id
    INNER JOIN module ON moduleid = module.id');
    return $questions->fetchAll();
}
function allMessages($pdo) {
    $messages = query($pdo, 'SELECT * FROM message');
    return $messages->fetchAll();
}



function searchQuestions($pdo, $search, $limit, $offset) {
    $query = 'SELECT question.id, text, `name`, email, modulename, image 
              FROM question
              INNER JOIN user ON userid = user.id
              INNER JOIN module ON moduleid = module.id
              WHERE text LIKE :search OR modulename LIKE :search
              LIMIT :limit OFFSET :offset';

    $stmt = $pdo->prepare($query);
    $stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function countSearchQuestions($pdo, $search) {
    $query = 'SELECT COUNT(*) FROM question
              INNER JOIN module ON moduleid = module.id
              WHERE text LIKE :search OR modulename LIKE :search';
    $stmt = $pdo->prepare($query);
    $stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetchColumn();
}
function fetchQuestions($pdo, $limit, $offset) {
    $sql = "SELECT question.id, text, `name`, email, modulename, image 
            FROM question
            INNER JOIN user ON userid = user.id
            INNER JOIN module ON moduleid = module.id
            LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
