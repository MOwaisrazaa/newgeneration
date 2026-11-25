@extends('bawanytraders.layouts.app')

@section('title', 'Frequently Asked Questions | Bawany Traders Official')

@section('content')

  <!-- BREADCRUMB -->
  <div class="breadcrumb-container" style="padding: 15px 0; background: var(--bg-light); border-bottom: 1px solid var(--border-color);">
    <div class="container" style="display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: var(--text-muted);">
      <a href="{{ route('home') }}" style="color: var(--primary-teal); text-decoration: none;">Home</a>
      <span>/</span>
      <span style="color: var(--text-dark); font-weight: 600;">FAQ & Help Center</span>
    </div>
  </div>

  <section style="padding: 40px 0 60px;">
    <div class="container" style="max-width: 900px;">
      
      <div style="background: linear-gradient(135deg, #0B1325 0%, #1A263E 100%); padding: 30px; border-radius: 16px; margin-bottom: 35px; color: var(--white); display: flex; justify-content: space-between; align-items: center;">
        <div>
          <h1 style="font-size: 1.8rem; margin-bottom: 8px;">Frequently Asked Questions</h1>
          <p style="opacity: 0.85; font-size: 0.95rem;">Find quick answers about delivery, payments, returns, and orders.</p>
        </div>
        <div style="font-size: 2.5rem; opacity: 0.3;">
          <i class="fas fa-question-circle"></i>
        </div>
      </div>

      <!-- FAQ Accordion List -->
      <div style="display: flex; flex-direction: column; gap: 15px; margin-bottom: 40px;">
        @forelse($publishedFaqs as $faq)
          <div style="background: var(--white); padding: 20px 25px; border-radius: 12px; border: 1px solid var(--border-color);">
            <h3 style="font-size: 1.1rem; margin-bottom: 8px; color: var(--text-dark);"><i class="fas fa-question" style="color: var(--primary-teal); margin-right: 10px;"></i>{{ $faq->question }}</h3>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin: 0; line-height: 1.6;">{{ $faq->answer ?: 'Our support team is currently reviewing this answer.' }}</p>
          </div>
        @empty
          <div style="background: var(--white); padding: 20px 25px; border-radius: 12px; border: 1px solid var(--border-color);">
            <h3 style="font-size: 1.1rem; margin-bottom: 8px;"><i class="fas fa-shipping-fast" style="color: var(--primary-teal); margin-right: 10px;"></i>How long does delivery take?</h3>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin: 0; line-height: 1.6;">Standard delivery across Pakistan takes 2 to 4 working days after order confirmation.</p>
          </div>
          <div style="background: var(--white); padding: 20px 25px; border-radius: 12px; border: 1px solid var(--border-color);">
            <h3 style="font-size: 1.1rem; margin-bottom: 8px;"><i class="fas fa-credit-card" style="color: var(--primary-teal); margin-right: 10px;"></i>What payment methods do you accept?</h3>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin: 0; line-height: 1.6;">We accept advance payments via JazzCash, Easypaisa, Bank Transfer, and Credit/Debit cards for safe and protected order processing.</p>
          </div>
        @endforelse
      </div>

      <!-- Ask Question Form -->
      <div style="background: var(--white); padding: 30px; border-radius: 16px; border: 1px solid var(--border-color);">
        <h3 style="font-size: 1.3rem; margin-bottom: 15px; border-bottom: 2px solid var(--primary-teal); padding-bottom: 10px;">Have a Question? Ask Us!</h3>
        <form action="{{ route('bawany.faq.ask') }}" method="POST">
          @csrf
          <div style="margin-bottom: 15px;">
            <textarea name="question" rows="3" placeholder="Type your question here..." required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 0.95rem;"></textarea>
          </div>
          <button type="submit" class="add-to-cart-btn" style="padding: 12px 25px; font-size: 0.95rem; width: auto;">Submit Question</button>
        </form>
      </div>

    </div>
  </section>

@endsection
