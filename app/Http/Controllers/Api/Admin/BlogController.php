<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BlogController extends Controller
{
    use ApiResponse;

    public function index()
    {
        try {
            $search = request()->get('search');
            $blog = Blog::query();

            if ($search) {
                $blog->where('title', 'like', '%'.$search.'%')
                    ->orWhere('blog', 'like', '%'.$search.'%');
            }

            $blog = $blog->latest()->paginate(500);

            return $this->successResponse($blog);
        } catch (\Exception $e) {
            Log::error('Error in fetching blog listing. Exception: '.$e->getMessage());

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function formatPayload($payload)
    {
        return $payload;
    }

    public function store()
    {
        try {
            DB::beginTransaction();

            $payload = $this->formatPayload(request()->all());

            //            $validator = Validator::make($payload, RequiredDocumentRequest::storeRules());
            //
            //            if ($validator->fails()) {
            //                return $this->badRequestResponse($validator->errors()->first(), '');
            //            }

            Blog::create($payload);

            DB::commit();

            return response()->json(['code' => 1, 'message' => 'Blog Created Successfully!']);
        } catch (\Exception $e) {

            DB::rollBack();
            report($e);
            Log::error('Error in saving blog. Exception: '.$e->getMessage());

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function edit(Blog $blog)
    {
        try {
            $blog = $blog->toArray();

            return $this->successResponse($blog);
        } catch (\Exception $e) {
            Log::error('Error in editing blog. Exception: '.$e->getMessage());

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function update(Request $request, Blog $blog)
    {
        try {
            $payload = $this->formatPayload(request()->all());

            //            $validator = Validator::make($payload, BlogRequest::updateRules($blog['id']));
            //
            //            if ($validator->fails()) {
            //                return $this->badRequest($validator->errors()->first(), '');
            //            }

            $blog->update($payload);

            return response()->json(['code' => 1, 'message' => 'Blog Updated Successfully!']);
        } catch (\Exception $e) {
            Log::error('Error in saving blog. Exception: '.$e->getMessage());

            return $this->badRequest(trans('views.generic.server_error'));
        }
    }

    public function destroy(Blog $blog)
    {
        try {
            $blog->delete();
        } catch (Exception $e) {
            report($e);
            Log::error('Error in delete blog: '.$e->getMessage());

            return $this->errorResponse('Error in Blog Delete');
        }

        return $this->badRequest(trans('views.generic.server_error'));
    }
}
