@extends('bawanytraders.layouts.app')

@section('title', 'My Profile | Bawany Traders Official')

@section('content')

  <!-- BREADCRUMB SECTION -->
  <div class="breadcrumb-container" style="padding: 14px 0; background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
    <div class="container">
      <div class="about-breadcrumb" style="font-size: 0.85rem; color: #00969A; font-weight: 600;">
        <a href="{{ route('home') }}" style="color: #00969A; text-decoration: none;">Home</a> 
        <i class="fas fa-chevron-right" style="font-size: 0.7rem; margin: 0 8px; color: #94a3b8;"></i> 
        <span style="color: #0f172a;">My Profile</span>
      </div>
    </div>
  </div>

  <!-- MAIN PROFILE SECTION -->
  <section class="profile-section" style="padding: 30px 0 60px 0; background-color: #f8fafc; min-height: 70vh;">
    <div class="container">

      <!-- Page Header Banner -->
      <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
        <div>
          <h1 style="font-size: 1.6rem; font-weight: 800; color: #0f172a; margin: 0 0 6px 0; line-height: 1.2;">My Profile</h1>
          <p style="font-size: 0.9rem; color: #64748b; margin: 0;">Manage your account details and track your personal order history.</p>
        </div>
        <div style="display: flex; align-items: center; gap: 12px; background: #f0fdfa; border: 1px solid #b2ebec; padding: 10px 16px; border-radius: 10px;">
          <div style="width: 38px; height: 38px; border-radius: 50%; background: #0d9488; color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1rem;">
            {{ strtoupper(substr($user->name, 0, 1)) }}
          </div>
          <div>
            <div style="font-weight: 800; color: #0f172a; font-size: 0.95rem;">{{ $user->name }}</div>
            <div style="font-size: 0.8rem; color: #0d9488; font-weight: 600;">{{ $user->email }}</div>
          </div>
        </div>
      </div>

      <!-- Flash Notifications -->
      @if(session('success'))
        <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; padding: 12px 18px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; font-weight: 600; display: flex; align-items: center; gap: 8px;">
          <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
      @endif

      @if($errors->any())
        <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 18px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem;">
          <ul style="margin: 0; padding-left: 18px;">
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- Profile Grid (2 Columns: Personal Info & Order History) -->
      <div style="display: grid; grid-template-columns: 360px 1fr; gap: 24px; align-items: start;">

        <!-- LEFT COLUMN: Personal Information Card -->
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 22px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
          <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 18px; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9;">
            <i class="fas fa-user-gear" style="color: #0d9488; font-size: 1.2rem;"></i>
            <h2 style="font-size: 1.1rem; font-weight: 800; color: #0f172a; margin: 0;">Personal Information</h2>
          </div>

          <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 14px;">
              <label style="display: block; font-size: 0.8rem; font-weight: 700; color: #475569; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.5px;">Full Name</label>
              <input type="text" name="name" value="{{ old('name', $user->name) }}" required style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; color: #0f172a; outline: none; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 14px;">
              <label style="display: block; font-size: 0.8rem; font-weight: 700; color: #475569; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.5px;">Email Address</label>
              <input type="email" value="{{ $user->email }}" disabled readonly style="width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; background: #f8fafc; border-radius: 8px; font-size: 0.9rem; color: #64748b; cursor: not-allowed; box-sizing: border-box;">
              <span style="font-size: 0.75rem; color: #94a3b8; margin-top: 3px; display: block;">Email is linked to account login</span>
            </div>

            <div style="margin-bottom: 14px;">
              <label style="display: block; font-size: 0.8rem; font-weight: 700; color: #475569; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.5px;">Phone Number</label>
              <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="e.g. 0314-0270274" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; color: #0f172a; outline: none; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 18px;">
              <label style="display: block; font-size: 0.8rem; font-weight: 700; color: #475569; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.5px;">City / Address</label>
              <input type="text" name="location" value="{{ old('location', $user->location) }}" placeholder="e.g. Lahore, Punjab" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; color: #0f172a; outline: none; box-sizing: border-box;">
            </div>

            <button type="submit" style="width: 100%; background: #0d9488; color: #ffffff; border: none; padding: 11px; border-radius: 8px; font-weight: 700; font-size: 0.9rem; cursor: pointer; transition: background 0.2s;">
              <i class="fas fa-save" style="margin-right: 6px;"></i> Save Changes
            </button>
          </form>
        </div>

        <!-- RIGHT COLUMN: Order History Card -->
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 22px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
          <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9;">
            <div style="display: flex; align-items: center; gap: 10px;">
              <i class="fas fa-box" style="color: #0d9488; font-size: 1.2rem;"></i>
              <h2 style="font-size: 1.1rem; font-weight: 800; color: #0f172a; margin: 0;">Order History</h2>
            </div>
            <span style="background: #f0fdfa; color: #0d9488; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid #b2ebec;">
              {{ $orders->count() }} {{ Str::plural('Order', $orders->count()) }}
            </span>
          </div>

          @forelse($orders as $order)
            @php
              $cartItems = json_decode($order->cart_items ?? '[]', true) ?: [];
              $itemCount = count($cartItems);
              $firstItemName = !empty($cartItems[0]['name']) ? $cartItems[0]['name'] : 'Bawany Product';
              $year = optional($order->created_at)->format('Y') ?? now()->format('Y');
              $orderDisplayId = sprintf('BWT-%s-%05d', $year, $order->id);

              $status = strtolower($order->status);
              $badgeBg = match($status) {
                'pending' => '#fef3c7',
                'paid', 'processing' => '#e0f2fe',
                'shipped' => '#ccfbf1',
                'completed', 'delivered' => '#dcfce7',
                default => '#fee2e2',
              };
              $badgeColor = match($status) {
                'pending' => '#d97706',
                'paid', 'processing' => '#0284c7',
                'shipped' => '#0d9488',
                'completed', 'delivered' => '#15803d',
                default => '#b91c1c',
              };
            @endphp

            <div style="border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; margin-bottom: 16px; background: #ffffff; transition: box-shadow 0.2s;">
              <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; margin-bottom: 10px; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9;">
                <div>
                  <span style="font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Order Number</span>
                  <div style="font-weight: 800; color: #0f172a; font-family: monospace; font-size: 0.95rem;">{{ $orderDisplayId }}</div>
                </div>

                <div>
                  <span style="font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Date</span>
                  <div style="font-weight: 600; color: #334155; font-size: 0.85rem;">{{ optional($order->created_at)->format('M d, Y') }}</div>
                </div>

                <div>
                  <span style="font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Status</span>
                  <div>
                    <span style="background: {{ $badgeBg }}; color: {{ $badgeColor }}; font-weight: 800; font-size: 0.75rem; padding: 3px 10px; border-radius: 12px; display: inline-block; text-transform: uppercase;">
                      {{ ucfirst($order->status) }}
                    </span>
                  </div>
                </div>
              </div>

              <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                  <div style="font-size: 0.9rem; font-weight: 700; color: #0f172a;">
                    {{ $firstItemName }} @if($itemCount > 1) <span style="font-weight: 500; color: #64748b; font-size: 0.8rem;">+ {{ $itemCount - 1 }} more</span> @endif
                  </div>
                  <div style="font-size: 0.8rem; color: #64748b; margin-top: 2px;">
                    Payment: <strong style="color: #334155;">{{ ucwords(str_replace('_', ' ', $order->payment_method ?? 'COD')) }}</strong>
                  </div>
                </div>

                <div style="text-align: right; display: flex; align-items: center; gap: 14px;">
                  <div>
                    <div style="font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Total</div>
                    <div style="font-size: 1rem; font-weight: 900; color: #0d9488;">PKR {{ number_format($order->final_total ?: $order->total) }}</div>
                  </div>

                  <div style="display: flex; gap: 8px;">
                    <a href="{{ route('orders.invoice', $order->id) }}" target="_blank" style="display: inline-flex; align-items: center; gap: 5px; padding: 6px 12px; background: #f1f5f9; color: #334155; border-radius: 6px; font-size: 0.8rem; font-weight: 700; text-decoration: none; border: 1px solid #cbd5e1;">
                      <i class="fas fa-file-invoice"></i> Invoice
                    </a>
                    <a href="{{ route('bawany.track-order', ['order_number' => $orderDisplayId, 'email' => $user->email]) }}" style="display: inline-flex; align-items: center; gap: 5px; padding: 6px 12px; background: #0d9488; color: #ffffff; border-radius: 6px; font-size: 0.8rem; font-weight: 700; text-decoration: none;">
                      <i class="fas fa-truck"></i> Track
                    </a>
                  </div>
                </div>
              </div>
            </div>
          @empty
            <div style="text-align: center; padding: 40px 20px; background: #f8fafc; border: 2px dashed #e2e8f0; border-radius: 10px;">
              <i class="fas fa-shopping-bag" style="font-size: 2.4rem; color: #cbd5e1; margin-bottom: 12px; display: block;"></i>
              <h3 style="font-size: 1.1rem; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">No orders placed yet</h3>
              <p style="font-size: 0.85rem; color: #64748b; margin: 0 0 16px 0;">Explore our collection of premium smartwatches & accessories and place your first order.</p>
              <a href="{{ route('bawany.collection') }}" style="display: inline-block; background: #0d9488; color: #ffffff; padding: 10px 22px; border-radius: 8px; font-weight: 700; font-size: 0.9rem; text-decoration: none;">
                <i class="fas fa-cart-shopping" style="margin-right: 6px;"></i> Shop Collection
              </a>
            </div>
          @endforelse
        </div>

      </div>

    </div>
  </section>

  <style>
    @media (max-width: 900px) {
      .profile-section div[style*="grid-template-columns"] {
        grid-template-columns: 1fr !important;
      }
    }
  </style>

@endsection
