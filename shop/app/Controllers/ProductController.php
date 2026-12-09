<?php
class ProductController
{
    /** Hiển thị danh sách sản phẩm, có lọc theo danh mục */
    public function index(): void
    {
        $categoryId = (isset($_GET['category_id']) && $_GET['category_id'] !== '')
            ? (int)$_GET['category_id']
            : null;

        $this->render('products/index', [
            'products'         => Product::allWithCategory($categoryId),
            'categories'       => Category::all(),
            'selectedCategory' => $categoryId,
        ]);
    }

    /** Hiển thị form thêm sản phẩm */
    public function create(): void
    {
        $this->render('products/create', [
            'categories' => Category::all(),
            'errors'     => [],
            'old'        => [],
        ]);
    }

    /** Xử lý lưu sản phẩm mới */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?action=create');
        }

        $data = [
            'name'        => trim($_POST['name'] ?? ''),
            'price'       => $_POST['price'] ?? '',
            'quantity'    => $_POST['quantity'] ?? '',
            'category_id' => $_POST['category_id'] ?? '',
        ];

        $errors = $this->validate($data);

        if (!empty($errors)) {
            $this->render('products/create', [
                'categories' => Category::all(),
                'errors'     => $errors,
                'old'        => $data,
            ]);
            return;
        }

        Product::create([
            'name'        => $data['name'],
            'price'       => (float)$data['price'],
            'quantity'    => (int)$data['quantity'],
            'category_id' => (int)$data['category_id'],
        ]);

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Thêm sản phẩm thành công!'];
        $this->redirect('index.php');
    }

    /** Xóa sản phẩm */
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php');
        }

        $id         = (int)($_POST['id'] ?? 0);
        $categoryId = (int)($_POST['category_id'] ?? 0);

        if ($id > 0 && Product::delete($id)) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Đã xóa sản phẩm.'];
        } else {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Không thể xóa sản phẩm.'];
        }

        // Giữ lại bộ lọc danh mục sau khi xóa
        $url = 'index.php' . ($categoryId > 0 ? '?category_id=' . $categoryId : '');
        $this->redirect($url);
    }

    /** Kiểm tra dữ liệu đầu vào */
    private function validate(array $data): array
    {
        $errors = [];

        if ($data['name'] === '') {
            $errors[] = 'Tên sản phẩm không được để trống.';
        } elseif (mb_strlen($data['name']) > 150) {
            $errors[] = 'Tên sản phẩm tối đa 150 ký tự.';
        }

        if (!is_numeric($data['price']) || (float)$data['price'] < 0) {
            $errors[] = 'Giá phải là số không âm.';
        }

        if (!ctype_digit((string)$data['quantity'])) {
            $errors[] = 'Số lượng phải là số nguyên không âm.';
        }

        if (!ctype_digit((string)$data['category_id'])
            || !Category::exists((int)$data['category_id'])) {
            $errors[] = 'Vui lòng chọn danh mục hợp lệ.';
        }

        return $errors;
    }

    /** Render view kèm layout */
    private function render(string $view, array $data = []): void
    {
        $data['flash'] = $this->pullFlash();
        extract($data);

        ob_start();
        require __DIR__ . '/../../views/' . $view . '.php';
        $content = ob_get_clean();

        require __DIR__ . '/../../views/layout.php';
    }

    private function pullFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }

    private function redirect(string $url): void
    {
        header("Location: $url");
        exit;
    }
}
