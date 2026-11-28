<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Vowspan will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'full-service-planning' => [
                'title' => 'Full-Service Planning',
                'summary' => 'End-to-end design, vendors, budget, and day-of leadership.',
                'body' => 'Vowspan builds the wedding file from venue shortlist through final timeline ownership.',
                'image' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1600&q=80',
            ],
            'month-of-coordination' => [
                'title' => 'Month-Of Coordination',
                'summary' => 'Final month polish with vendor confirmations and run sheets.',
                'body' => 'Month-of packages inherit existing vendors and lock the day-of minute map.',
                'image' => 'https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?auto=format&fit=crop&w=1600&q=80',
            ],
            'day-of-management' => [
                'title' => 'Day-Of Management',
                'summary' => 'On-site leadership for ceremony and reception cues.',
                'body' => 'Day-of managers carry radio cues, vendor check-ins, and rain contingencies.',
                'image' => 'https://images.unsplash.com/photo-1520854221256-17451cc331bf?auto=format&fit=crop&w=1600&q=80',
            ],
            'elopement-planning' => [
                'title' => 'Elopement Planning',
                'summary' => 'Intimate ceremonies with lean vendor lists.',
                'body' => 'Elopements keep permits, photographers, and timelines tight for small guest counts.',
                'image' => 'https://images.unsplash.com/photo-1511285560929-80b456fd6d76?auto=format&fit=crop&w=1600&q=80',
            ],
            'vendor-sourcing' => [
                'title' => 'Vendor Sourcing',
                'summary' => 'Curated introductions for photo, floral, and catering fits.',
                'body' => 'Sourcing logs quotes and deposits so budgets stay visible.',
                'image' => 'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1600&q=80',
            ],
            'design-styling' => [
                'title' => 'Design + Styling',
                'summary' => 'Moodboards, color stories, and rental maps.',
                'body' => 'Design packages attach floor plans and prop inventory to the wedding project.',
                'image' => 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
