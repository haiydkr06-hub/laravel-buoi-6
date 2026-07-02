<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StorePostRequest;
use App\Models\Post; // Nạp Model Post vào để sử dụng

class PostController extends Controller
{
    /**
     * 1. Cập nhật index(): Lấy danh sách bài viết mới nhất và phân trang (Mục 2)
     */
    public function index()
    {
        // Lấy bài viết mới nhất, phân trang mỗi trang 10 bài
        $posts = Post::latest()->paginate(10); 

        return view('posts.index', compact('posts'));
    }

    /**
     * 2. Hiển thị Form tạo bài viết mới
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * 3. Cập nhật store(): Xử lý dữ liệu và lưu bài viết qua Eloquent (Mục 4)
     */
    public function store(StorePostRequest $request)
    {
        // Chạy Validate dữ liệu từ Request Form
        $validated = $request->validate([
            'title'   => 'required|string|min:5|max:255',
            'content' => 'required|string|min:10',
            // Cương có thể thêm các cột khác của schema vào đây nếu form yêu cầu nhập (ví dụ: slug, category_id...)
        ]);

        // Tạo và lưu bài viết mới vào Database thông qua Eloquent Model
        Post::create($validated); 

        return redirect()->route('posts.index')->with('success', 'Tạo bài viết thành công!');
    }

    /**
     * 4. Cập nhật show(): Hiển thị chi tiết bài viết (Mục 3)
     */
    public function show($id)
    {
        // Tìm bài viết theo ID, nếu không tồn tại tự động nhảy vào trang lỗi 404
        $post = Post::findOrFail($id); 

        return view('posts.show', compact('post'));
    }

    /**
     * 5. Hiển thị Form chỉnh sửa bài viết
     */
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        
        return view('posts.edit', compact('post'));
    }

    /**
     * 6. Cập nhật update(): Tiến hành sửa dữ liệu bài viết (Mục 5)
     */
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $validated = $request->validate([
            'title'   => 'required|string|min:5|max:255',
            'content' => 'required|string|min:10',
        ]);

        // Cập nhật dữ liệu xuống Database
        $post->update($validated); 

        return redirect()->route('posts.index')->with('success', 'Cập nhật bài viết thành công!');
    }

    /**
     * 7. Cập nhật destroy(): Xóa bài viết (Mục 6)
     */
    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        // Thực hiện xóa bài viết
        $post->delete(); 

        return redirect()->route('posts.index')->with('success', 'Xóa bài viết thành công!');
    }
}