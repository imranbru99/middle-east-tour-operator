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

        return back()->with('success', 'Thanks! Oasisfold will follow up within one business day.');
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
            'middle-east-brief' => [
                'title' => 'Middle East Brief',
                'summary' => 'Regions, season, and party size.',
                'body' => 'Oasisfold stores heat windows and the first souk hold on one board.',
                'image' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=1600&q=80',
            ],
            'desert-desk' => [
                'title' => 'Desert Desk',
                'summary' => 'Camp legs and heat notes.',
                'body' => 'Desert jobs publish call times and camp contacts.',
                'image' => 'https://images.unsplash.com/photo-1518684079-3c930d537eca?auto=format&fit=crop&w=1600&q=80',
            ],
            'souk-stack' => [
                'title' => 'Souk Stack',
                'summary' => 'Markets sequenced across cities.',
                'body' => 'Souk jobs store deposits and guide windows.',
                'image' => 'https://images.unsplash.com/photo-1580674684081-7617fbf3d745?auto=format&fit=crop&w=1600&q=80',
            ],
            'heritage-itinerary' => [
                'title' => 'Heritage Itinerary',
                'summary' => 'Day plans with transit buffers.',
                'body' => 'Itinerary jobs attach meal windows and mosque checks.',
                'image' => 'https://images.unsplash.com/photo-1546412414-e1885256303f?auto=format&fit=crop&w=1600&q=80',
            ],
            'desert-kit-routing' => [
                'title' => 'Desert-Kit Routing',
                'summary' => 'Scarves, hydration packs, and handoffs.',
                'body' => 'Kit jobs publish pickup windows and inventory credits.',
                'image' => 'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=1600&q=80',
            ],
            'tour-week-support' => [
                'title' => 'Tour-Week Support',
                'summary' => 'Day-of changes with status boards.',
                'body' => 'Support jobs flag urgency and the next supplier callback.',
                'image' => 'https://images.unsplash.com/photo-1466442929977-17f833a4aeae?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
