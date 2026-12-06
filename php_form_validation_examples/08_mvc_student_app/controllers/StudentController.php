<?php
// StudentController.php - CONTROLLER: receives the request, asks the model, chooses the view.
class StudentController {
    private StudentModel $model;

    public function __construct(StudentModel $model) {
        $this->model = $model;
    }

    // load a view inside the common layout
    private function render($view, $data = []) {
        extract($data); // makes $students, $errors ... available
        $viewFile = __DIR__ . "/../views/" . $view . ".php";
        require __DIR__ . "/../views/layout.php";
    }

    private function redirect($action, $params = []) {
        header("Location: " . url($action, $params));
        exit();
    }

    // read the ?id= value from the URL. Returns 0 when it is not a good number.
    private function getId() {
        $id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
        return ($id === false) ? 0 : $id;
    }

    private function emptyValues() {
        return ["name" => "", "student_id" => "", "email" => "", "department" => "", "cgpa" => ""];
    }

    // ---------- GET actions: only show something ----------

    // list + search (index.php?action=index&q=rahim)
    public function index() {
        $q = $_GET["q"] ?? "";
        $q = is_string($q) ? trim($q) : "";

        $messages = [
            "created" => "Student added successfully.",
            "updated" => "Student updated successfully.",
            "deleted" => "Student deleted."
        ];
        $msgKey = $_GET["msg"] ?? "";
        $message = (is_string($msgKey) && isset($messages[$msgKey])) ? $messages[$msgKey] : "";

        $this->render("list", [
            "title"    => "All Students",
            "students" => $this->model->search($q),
            "q"        => $q,
            "message"  => $message
        ]);
    }

    public function create() {
        $this->render("form", [
            "title"      => "Add Student",
            "formAction" => url("store"),
            "values"     => $this->emptyValues(),
            "errors"     => []
        ]);
    }

    public function show() {
        $student = $this->model->find($this->getId());
        if ($student === null) {
            $this->notFound();
            return;
        }
        $this->render("show", ["title" => "Student Details", "student" => $student]);
    }

    public function edit() {
        $id = $this->getId();
        $student = $this->model->find($id);
        if ($student === null) {
            $this->notFound();
            return;
        }
        $this->render("form", [
            "title"      => "Edit Student",
            "formAction" => url("update", ["id" => $id]),
            "values"     => [
                "name" => $student->name, "student_id" => $student->studentId,
                "email" => $student->email, "department" => $student->department,
                "cgpa" => (string) $student->cgpa
            ],
            "errors"     => []
        ]);
    }

    // ---------- POST actions: change something, then redirect ----------

    public function store() {
        list($clean, $errors) = $this->model->validate($_POST);

        if (count($errors) > 0) {
            // show the form again: errors + old values
            $this->render("form", [
                "title"      => "Add Student",
                "formAction" => url("store"),
                "values"     => $clean,
                "errors"     => $errors
            ]);
            return;
        }

        $this->model->create($clean);
        $this->redirect("index", ["msg" => "created"]); // Post / Redirect / Get
    }

    public function update() {
        $id = $this->getId(); // the id travels in the URL: index.php?action=update&id=2
        if ($this->model->find($id) === null) {
            $this->notFound();
            return;
        }
        list($clean, $errors) = $this->model->validate($_POST, $id);

        if (count($errors) > 0) {
            $this->render("form", [
                "title"      => "Edit Student",
                "formAction" => url("update", ["id" => $id]),
                "values"     => $clean,
                "errors"     => $errors
            ]);
            return;
        }

        $this->model->update($id, $clean);
        $this->redirect("index", ["msg" => "updated"]);
    }

    public function delete() {
        // the id travels in a hidden field of the POST form
        $id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
        if ($id === false || $this->model->find($id) === null) {
            $this->notFound();
            return;
        }
        $this->model->delete($id);
        $this->redirect("index", ["msg" => "deleted"]);
    }

    public function notFound() {
        http_response_code(404);
        $this->render("notfound", ["title" => "Not Found"]);
    }
}
