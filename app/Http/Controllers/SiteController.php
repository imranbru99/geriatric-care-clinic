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

        return back()->with('success', 'Thanks! Oakspan will follow up within one business day.');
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
            'comprehensive-geriatric-assessment' => [
                'title' => 'Comprehensive Geriatric Assessment',
                'summary' => 'Full functional and medical review.',
                'body' => 'Oakspan logs domains and caregiver notes on the assessment job.',
                'image' => 'https://images.unsplash.com/photo-1576765608535-5f04d1e3f289?auto=format&fit=crop&w=1600&q=80',
            ],
            'medication-reconciliation' => [
                'title' => 'Medication Reconciliation',
                'summary' => 'Bottle-by-bottle review with pharmacy flags.',
                'body' => 'Med jobs attach photo lists and interaction notes.',
                'image' => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1600&q=80',
            ],
            'cognitive-screening' => [
                'title' => 'Cognitive Screening',
                'summary' => 'Structured screens with follow-up windows.',
                'body' => 'Cognitive visits schedule recheck slots beside invoices.',
                'image' => 'https://images.unsplash.com/photo-1582750433449-648ed127bb54?auto=format&fit=crop&w=1600&q=80',
            ],
            'fall-risk-program' => [
                'title' => 'Fall-Risk Program',
                'summary' => 'Home hazard review plus PT referral.',
                'body' => 'Fall plans track equipment and visit cadence.',
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80',
            ],
            'chronic-care-management' => [
                'title' => 'Chronic Care Management',
                'summary' => 'Month-to-month CCM with check-in boards.',
                'body' => 'CCM jobs document call windows and goal notes.',
                'image' => 'https://images.unsplash.com/photo-1516574187841-cb9cc2ca948b?auto=format&fit=crop&w=1600&q=80',
            ],
            'caregiver-coaching-visit' => [
                'title' => 'Caregiver Coaching Visit',
                'summary' => 'Education for family caregivers.',
                'body' => 'Coaching visits attach resources and next clinic dates.',
                'image' => 'https://images.unsplash.com/photo-1526256262350-7b537303c061?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
