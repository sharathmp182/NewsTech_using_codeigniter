<?php

namespace App\Controllers;

use App\Models\NewsModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class AdminController extends BaseController
{
    // Display admin dashboard
    public function index()
    {
        return view('admin/dashboard');
    }

    // Display all news articles
    public function news()
    {
        $newsModel = new NewsModel();

        $data['news'] = $newsModel
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('admin/news/index', $data);
    }

    // Display Add News form
    public function create()
    {
        return view('admin/news/create');
    }

    // Save new news article
    public function store()
    {
        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'description' => 'required',
            'content' => 'required',
            'category' => 'required|max_length[100]',
            'status' => 'required|in_list[draft,published]'
        ];

        if (!$this->validate($rules)) {
            return view('admin/news/create', [
                'validation' => $this->validator
            ]);
        }

        $imageName = null;
        $imagePath = FCPATH . 'uploads/news';
        $image = $this->request->getFile('image');

        // Upload image if provided
        if ($image && $image->getError() !== UPLOAD_ERR_NO_FILE) {

            if (\in_array($image->getError(), [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Image size must not exceed 2 MB.');
            }

            if (!$image->isValid() || $image->hasMoved()) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Image upload failed.');
            }

            $allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!\in_array($image->getMimeType(), $allowedTypes, true)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Only JPG, PNG and WEBP images are allowed.');
            }

            if ($image->getSize() > 2 * 1024 * 1024) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Image size must not exceed 2 MB.');
            }

            if (!is_dir($imagePath) && !mkdir($imagePath, 0755, true) && !is_dir($imagePath)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'The news image directory is not available.');
            }

            $imageName = $image->getRandomName();

            $image->move($imagePath, $imageName);
        }

        $newsModel = new NewsModel();

        $inserted = $newsModel->insert([
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'content' => $this->request->getPost('content'),
            'category' => $this->request->getPost('category'),
            'image' => $imageName,
            'status' => $this->request->getPost('status')
        ]);

        if ($inserted === false) {
            $uploadedImagePath = $imageName === null
                ? null
                : $imagePath . DIRECTORY_SEPARATOR . $imageName;

            if ($uploadedImagePath !== null && is_file($uploadedImagePath) && !unlink($uploadedImagePath)) {
                log_message('error', 'Unable to remove unreferenced news image: {path}', [
                    'path' => $uploadedImagePath,
                ]);
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Unable to save the news article. Please try again.');
        }

        return redirect()->to('/admin/news')
            ->with('success', 'News article added successfully.');
    }

    // Display Edit News form
    public function edit($id)
    {
        $newsModel = new NewsModel();

        $article = $newsModel->find($id);

        if (!$article) {
            throw PageNotFoundException::forPageNotFound(
                'News article not found.'
            );
        }

        return view('admin/news/edit', [
            'article' => $article
        ]);
    }

    // Update existing news article
    public function update($id)
    {
        $newsModel = new NewsModel();

        $article = $newsModel->find($id);

        if (!$article) {
            throw PageNotFoundException::forPageNotFound(
                'News article not found.'
            );
        }

        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'description' => 'required',
            'content' => 'required',
            'category' => 'required|max_length[100]',
            'status' => 'required|in_list[draft,published]'
        ];

        if (!$this->validate($rules)) {
            return view('admin/news/edit', [
                'article' => $article,
                'validation' => $this->validator
            ]);
        }

        // Keep the existing image
        $imageName = $article['image'];
        $imagePath = FCPATH . 'uploads/news';

        $image = $this->request->getFile('image');

        // Process replacement image
        if ($image && $image->getError() !== UPLOAD_ERR_NO_FILE) {

            if (\in_array($image->getError(), [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Image size must not exceed 2 MB.');
            }

            if (!$image->isValid() || $image->hasMoved()) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Image upload failed.');
            }

            $allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!\in_array($image->getMimeType(), $allowedTypes, true)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Only JPG, PNG and WEBP images are allowed.');
            }

            if ($image->getSize() > 2 * 1024 * 1024) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Image size must not exceed 2 MB.');
            }

            if (!is_dir($imagePath) && !mkdir($imagePath, 0755, true) && !is_dir($imagePath)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'The news image directory is not available.');
            }

            $imageName = $image->getRandomName();

            $image->move($imagePath, $imageName);
        }

        $updated = $newsModel->update($id, [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'content' => $this->request->getPost('content'),
            'category' => $this->request->getPost('category'),
            'image' => $imageName,
            'status' => $this->request->getPost('status')
        ]);

        if (!$updated) {
            if ($imageName !== $article['image']) {
                $uploadedImagePath = $imagePath . DIRECTORY_SEPARATOR . $imageName;

                if (is_file($uploadedImagePath) && !unlink($uploadedImagePath)) {
                    log_message('error', 'Unable to remove unreferenced news image: {path}', [
                        'path' => $uploadedImagePath,
                    ]);
                }
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Unable to update the news article. Please try again.');
        }

        if ($imageName !== $article['image'] && !empty($article['image'])) {
            $oldImagePath = $imagePath . DIRECTORY_SEPARATOR . basename($article['image']);

            if (basename($article['image']) === $article['image']
                && is_file($oldImagePath)
                && !unlink($oldImagePath)
            ) {
                log_message('error', 'Unable to remove replaced news image: {path}', [
                    'path' => $oldImagePath,
                ]);
            }
        }

        return redirect()->to('/admin/news')
            ->with('success', 'News article updated successfully.');
    }

    // Delete news article
    public function delete($id)
    {
        $newsModel = new NewsModel();

        $article = $newsModel->find($id);

        if (!$article) {
            throw PageNotFoundException::forPageNotFound(
                'News article not found.'
            );
        }

        if (!$newsModel->delete($id)) {
            return redirect()->back()
                ->with('error', 'Unable to delete the news article. Please try again.');
        }

        if (!empty($article['image']) && basename($article['image']) === $article['image']) {
            $imagePath = FCPATH . 'uploads/news' . DIRECTORY_SEPARATOR . $article['image'];

            if (is_file($imagePath) && !unlink($imagePath)) {
                log_message('error', 'Unable to remove deleted news image: {path}', [
                    'path' => $imagePath,
                ]);
            }
        }

        return redirect()->to('/admin/news')
            ->with('success', 'News article deleted successfully.');
    }
}
