<?php

namespace Modules\Blog\app\Http\Controllers;

use App\Enums\RedirectType;
use App\Http\Controllers\Controller;
use App\Traits\RedirectHelperTrait;
use Illuminate\Http\Request;
use Modules\Blog\app\Models\BlogComment;

class BlogCommentController extends Controller {

    use RedirectHelperTrait;
    public function index() {
        checkAdminHasPermissionAndThrowException('blog.comment.view');

        $comments = BlogComment::latest()->paginate(10);
        return view('blog::Comment.index', compact('comments'));
    }

    public function show($id) {
        checkAdminHasPermissionAndThrowException('blog.comment.view');
        $comments = BlogComment::where('blog_id', $id)->latest()->paginate(10);
        return view('blog::Comment.show', compact('comments'));
    }

    public function destroy($id) {
        checkAdminHasPermissionAndThrowException('blog.comment.delete');
        BlogComment::findOrFail($id)?->delete();

        return $this->redirectWithMessage(RedirectType::DELETE->value, 'admin.blog-comment.index');
    }

    public function statusUpdate($id) {
        checkAdminHasPermissionAndThrowException('blog.comment.update');
        $blogCategory = BlogComment::find($id);
        if ($blogCategory) {
            $status = $blogCategory->status == 1 ? 0 : 1;
            $blogCategory->update(['status' => $status]);

            $notification = __('Updated Successfully');

            return response()->json([
                'success' => true,
                'message' => $notification,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => __('Failed!'),
        ]);
    }
}