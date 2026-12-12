<?php

namespace App\Controllers;

use App\Models\NewsModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class NewsController extends BaseController
{
    // Display published news with search and category filtering
    public function index()
    {
        $newsModel = new NewsModel();

        // Get search and category values from URL
        $search = trim($this->request->getGet('search') ?? '');
        $category = trim($this->request->getGet('category') ?? '');

        // Start with published news only
        $builder = $newsModel
            ->where('status', 'published');

        // Search by title or description
        if ($search !== '') {

            $builder->groupStart()
                ->like('title', $search)
                ->orLike('description', $search)
                ->groupEnd();
        }

        // Filter by category
        if ($category !== '') {
            $builder->where('category', $category);
        }

        // Get filtered news
        $data['news'] = $builder
            ->orderBy('created_at', 'DESC')
            ->findAll();

        // Get available categories
        $data['categories'] = $newsModel
            ->select('category')
            ->where('status', 'published')
            ->distinct()
            ->orderBy('category', 'ASC')
            ->findColumn('category');

        // Send search and category values to the view
        $data['search'] = $search;
        $data['selectedCategory'] = $category;

        return view('home', $data);
    }

    // Display a single news article
    public function show($id)
    {
        $newsModel = new NewsModel();

        $article = $newsModel
            ->where('status', 'published')
            ->find($id);

        // Check whether the article exists
        if (!$article) {
            throw PageNotFoundException::forPageNotFound(
                'News article not found.'
            );
        }

        // Send article data to the article view
        $data['article'] = $article;

        return view('article', $data);
    }
}
