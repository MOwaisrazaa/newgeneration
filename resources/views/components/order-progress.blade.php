@props(['order'])

@php
    $orderModel = is_a($order, \App\Models\Order::class) ? $order : (isset($order['rawOrder']) ? $order['rawOrder'] : null);
    $rawStatus = strtolower($orderModel ? ($orderModel->status ?: 'pending') : ($order['status'] ?? 'pending'));

    $billing = [];
    if ($orderModel && $orderModel->billing_address) {
        $billing = json_decode($orderModel->billing_address, true) ?? [];
    } elseif (isset($order['billingAddress']) && is_array($order['billingAddress'])) {
        $billing = $order['billingAddress'];
    }

    $delMethodRaw = strtolower(
        ($orderModel ? ($orderModel->shipping_method ?? $orderModel->delivery_method) : null)
        ?? ($billing['delivery_method'] ?? '')
        ?? ($billing['shipping_method'] ?? '')
        ?? ($billing['delivery_option'] ?? '')
    );

    $isStorePickup = (isset($order['isStorePickup']) && $order['isStorePickup'])
        || in_array($delMethodRaw, ['pickup', 'store_pickup', 'store pickup', 'self_pickup', 'click_and_collect']);

    if ($isStorePickup) {
        $statusMap = [
            'pending'          => ['label' => 'Order Confirmed', 'step' => 1],
            'paid'             => ['label' => 'Preparing for Pickup', 'step' => 2],
            'processing'       => ['label' => 'Preparing for Pickup', 'step' => 2],
            'preparing'        => ['label' => 'Preparing for Pickup', 'step' => 2],
            'packed'           => ['label' => 'Preparing for Pickup', 'step' => 2],
            'shipped'          => ['label' => 'Ready for Pickup', 'step' => 3],
            'out_for_delivery' => ['label' => 'Ready for Pickup', 'step' => 3],
            'ready'            => ['label' => 'Ready for Pickup', 'step' => 3],
            'completed'        => ['label' => 'Picked Up', 'step' => 4],
            'delivered'        => ['label' => 'Picked Up', 'step' => 4],
            'picked_up'        => ['label' => 'Picked Up', 'step' => 4],
            'rejected'         => ['label' => 'Cancelled', 'step' => 0],
            'cancelled'        => ['label' => 'Cancelled', 'step' => 0],
            'failed'           => ['label' => 'Cancelled', 'step' => 0],
        ];
        $steps = [
            1 => ['label' => 'Order Confirmed', 'icon' => 'check-circle-2', 'fa' => 'fa-circle-check'],
            2 => ['label' => 'Preparing for Pickup', 'icon' => 'package', 'fa' => 'fa-box-archive'],
            3 => ['label' => 'Ready for Pickup', 'icon' => 'shopping-bag', 'fa' => 'fa-bag-shopping'],
            4 => ['label' => 'Picked Up', 'icon' => 'store', 'fa' => 'fa-store'],
        ];
    } else {
        $statusMap = [
            'pending'          => ['label' => 'Order Confirmed', 'step' => 1],
            'paid'             => ['label' => 'Processing', 'step' => 2],
            'processing'       => ['label' => 'Processing', 'step' => 2],
            'preparing'        => ['label' => 'Processing', 'step' => 2],
            'packed'           => ['label' => 'Processing', 'step' => 2],
            'shipped'          => ['label' => 'Shipped', 'step' => 3],
            'out_for_delivery' => ['label' => 'Out for Delivery', 'step' => 3],
            'completed'        => ['label' => 'Delivered', 'step' => 4],
            'delivered'        => ['label' => 'Delivered', 'step' => 4],
            'rejected'         => ['label' => 'Cancelled', 'step' => 0],
            'cancelled'        => ['label' => 'Cancelled', 'step' => 0],
            'failed'           => ['label' => 'Cancelled', 'step' => 0],
        ];
        $steps = [
            1 => ['label' => 'Order Confirmed', 'icon' => 'check-circle-2', 'fa' => 'fa-circle-check'],
            2 => ['label' => 'Processing', 'icon' => 'package', 'fa' => 'fa-box-archive'],
            3 => ['label' => 'Shipped', 'icon' => 'truck', 'fa' => 'fa-truck-fast'],
            4 => ['label' => 'Delivered', 'icon' => 'home', 'fa' => 'fa-house'],
        ];
    }

    $statusInfo = $statusMap[$rawStatus] ?? ['label' => $steps[1]['label'], 'step' => 1];
    $stepStatus = $statusInfo['step'];
    $isCancelled = ($stepStatus === 0);

    // Real database timestamps (using app timezone)
    $createdAt = $orderModel ? $orderModel->created_at : (isset($order['createdAt']) ? \Carbon\Carbon::parse($order['createdAt']) : (isset($order['orderDate']) ? \Carbon\Carbon::parse($order['orderDate']) : null));
    $formattedCreatedAt = $createdAt ? $createdAt->format('M j, Y, g:i A') : 'Pending';

    $updatedAt = $orderModel ? $orderModel->updated_at : (isset($order['updatedAt']) ? \Carbon\Carbon::parse($order['updatedAt']) : null);
    $formattedUpdatedAt = ($updatedAt && $updatedAt->ne($createdAt)) ? $updatedAt->format('M j, Y, g:i A') : null;
@endphp

<style>
    .bwt-progress-vertical {
        display: none;
    }
    @media (max-width: 768px) {
        .bwt-progress-horizontal {
            display: none !important;
        }
        .bwt-progress-vertical {
            display: block !important;
        }
        .bwt-order-progress-card {
            padding: 16px 16px !important;
        }
        .bwt-v-stepper {
            display: flex;
            flex-direction: column;
            gap: 0;
            padding-left: 4px;
            margin-top: 8px;
        }
        .bwt-v-step {
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }
        .bwt-v-node-col {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 36px;
            flex-shrink: 0;
        }
        .bwt-v-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #ffffff;
            border: 2px solid #cbd5e1;
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
        }
        .bwt-v-icon.completed {
            background: #0d9488;
            border-color: #0d9488;
            color: #ffffff;
        }
        .bwt-v-icon.cancelled {
            background: #ef4444;
            border-color: #ef4444;
            color: #ffffff;
        }
        .bwt-v-icon i, .bwt-v-icon svg {
            font-size: 0.95rem !important;
            width: 16px !important;
            height: 16px !important;
        }
        .bwt-v-line {
            width: 2px;
            height: 32px;
            background: #e2e8f0;
            margin: 2px 0;
        }
        .bwt-v-line.active {
            background: #0d9488;
        }
        .bwt-v-text-col {
            display: flex;
            flex-direction: column;
            padding-top: 6px;
            padding-bottom: 14px;
        }
        .bwt-v-title {
            font-size: 0.88rem;
            font-weight: 700;
            color: #64748b;
        }
        .bwt-v-title.active {
            color: #0f172a;
        }
        .bwt-v-title.text-danger {
            color: #ef4444;
        }
        .bwt-v-subtext {
            font-size: 0.76rem;
            color: #64748b;
            margin-top: 2px;
        }
        .bwt-v-subtext.text-danger {
            color: #ef4444;
        }
    }
</style>

<div class="bwt-confirm-card bwt-order-progress-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px 28px; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);">
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 4px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-clock" data-lucide="clock" style="font-size: 1.25rem; width: 22px; height: 22px; color: #0d9488; display: flex; align-items: center; justify-content: center;"></i>
            <h3 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin: 0;">Order Progress</h3>
        </div>
        <span style="font-weight: 800; font-size: 0.9rem; color: #0d9488; background: rgba(13, 148, 136, 0.08); border: 1px solid rgba(13, 148, 136, 0.25); padding: 4px 12px; border-radius: 8px; font-family: monospace;">
            {{ $order['orderNumber'] ?? ('BWT-' . now()->format('Y') . '-' . sprintf('%05d', $orderModel ? $orderModel->id : 0)) }}
        </span>
    </div>
    <p style="font-size: 0.85rem; color: #64748b; margin: 0 0 24px 0;">We’ll keep you updated every step of the way.</p>

    @if($isCancelled)
        <!-- Terminal Cancelled Progress Stepper (Desktop Horizontal) -->
        <div class="bwt-progress-stepper-wrapper bwt-progress-horizontal" style="position: relative; padding: 0 10px;">
            <div class="bwt-stepper-line" style="position: absolute; top: 22px; left: 40px; right: 40px; height: 3px; background: #fee2e2; z-index: 1;">
                <div class="bwt-stepper-line-active" style="height: 100%; background: #ef4444; width: 100%;"></div>
            </div>

            <div class="bwt-stepper-nodes" style="display: flex; justify-content: space-between; position: relative; z-index: 2;">
                <!-- Step 1: Order Confirmed -->
                <div class="bwt-step-node" style="display: flex; flex-direction: column; align-items: center; text-align: center;">
                    <div class="bwt-step-icon completed" style="width: 44px; height: 44px; border-radius: 50%; background: #0d9488; border: 2px solid #0d9488; color: #ffffff; display: flex; align-items: center; justify-content: center; margin-bottom: 8px;">
                        <i class="fas fa-circle-check" data-lucide="check-circle-2" style="font-size: 1.15rem; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center;"></i>
                    </div>
                    <span style="font-size: 0.85rem; font-weight: 700; color: #0f172a;">Order Confirmed</span>
                    <span style="font-size: 0.72rem; color: #64748b; margin-top: 2px;">{{ $formattedCreatedAt }}</span>
                </div>

                <!-- Step 2: Cancelled -->
                <div class="bwt-step-node" style="display: flex; flex-direction: column; align-items: center; text-align: center;">
                    <div class="bwt-step-icon cancelled" style="width: 44px; height: 44px; border-radius: 50%; background: #ef4444; border: 2px solid #ef4444; color: #ffffff; display: flex; align-items: center; justify-content: center; margin-bottom: 8px;">
                        <i class="fas fa-circle-xmark" data-lucide="x-circle" style="font-size: 1.15rem; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center;"></i>
                    </div>
                    <span style="font-size: 0.85rem; font-weight: 700; color: #ef4444;">Cancelled</span>
                    <span style="font-size: 0.72rem; color: #ef4444; margin-top: 2px;">{{ $formattedUpdatedAt ?? 'Order Cancelled' }}</span>
                </div>
            </div>
        </div>

        <!-- Terminal Cancelled Progress Stepper (Mobile Vertical) -->
        <div class="bwt-progress-vertical">
            <div class="bwt-v-stepper">
                <div class="bwt-v-step">
                    <div class="bwt-v-node-col">
                        <div class="bwt-v-icon completed">
                            <i class="fas fa-circle-check" data-lucide="check-circle-2"></i>
                        </div>
                        <div class="bwt-v-line active"></div>
                    </div>
                    <div class="bwt-v-text-col">
                        <span class="bwt-v-title active">Order Confirmed</span>
                        <span class="bwt-v-subtext">{{ $formattedCreatedAt }}</span>
                    </div>
                </div>
                <div class="bwt-v-step">
                    <div class="bwt-v-node-col">
                        <div class="bwt-v-icon cancelled">
                            <i class="fas fa-circle-xmark" data-lucide="x-circle"></i>
                        </div>
                    </div>
                    <div class="bwt-v-text-col">
                        <span class="bwt-v-title text-danger">Cancelled</span>
                        <span class="bwt-v-subtext text-danger">{{ $formattedUpdatedAt ?? 'Order Cancelled' }}</span>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Canonical 4-Step Progress Stepper (Desktop Horizontal) -->
        <div class="bwt-progress-stepper-wrapper bwt-progress-horizontal" style="position: relative; padding: 0 10px;">
            <div class="bwt-stepper-line" style="position: absolute; top: 22px; left: 40px; right: 40px; height: 3px; background: #e2e8f0; z-index: 1;">
                <div class="bwt-stepper-line-active" style="height: 100%; background: #0d9488; width: {{ max(0, min(100, ($stepStatus - 1) * 33.333)) }}%;"></div>
            </div>

            <div class="bwt-stepper-nodes" style="display: flex; justify-content: space-between; position: relative; z-index: 2;">
                @foreach([1, 2, 3, 4] as $stIndex)
                    @php
                        $stData = $steps[$stIndex];
                        $isComp = $stepStatus >= $stIndex;
                    @endphp
                    <div class="bwt-step-node" style="display: flex; flex-direction: column; align-items: center; text-align: center;">
                        <div class="bwt-step-icon {{ $isComp ? 'completed' : '' }}" style="width: 44px; height: 44px; border-radius: 50%; background: {{ $isComp ? '#0d9488' : '#ffffff' }}; border: 2px solid {{ $isComp ? '#0d9488' : '#cbd5e1' }}; color: {{ $isComp ? '#ffffff' : '#94a3b8' }}; display: flex; align-items: center; justify-content: center; margin-bottom: 8px;">
                            <i class="fas {{ $stData['fa'] ?? 'fa-circle' }}" data-lucide="{{ $stData['icon'] }}" style="font-size: 1.15rem; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center;"></i>
                        </div>
                        <span style="font-size: 0.85rem; font-weight: 700; color: #0f172a;">{{ $stData['label'] }}</span>
                        <span style="font-size: 0.72rem; color: #64748b; margin-top: 2px;">
                            @if($stIndex === 1)
                                {{ $formattedCreatedAt }}
                            @elseif($stIndex === $stepStatus)
                                {{ $formattedUpdatedAt ?? 'In Progress' }}
                            @elseif($isComp)
                                Completed
                            @else
                                Pending
                            @endif
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Canonical 4-Step Progress Stepper (Mobile Vertical) -->
        <div class="bwt-progress-vertical">
            <div class="bwt-v-stepper">
                @foreach([1, 2, 3, 4] as $stIndex)
                    @php
                        $stData = $steps[$stIndex];
                        $isComp = $stepStatus >= $stIndex;
                        $isLast = ($stIndex === 4);
                    @endphp
                    <div class="bwt-v-step">
                        <div class="bwt-v-node-col">
                            <div class="bwt-v-icon {{ $isComp ? 'completed' : '' }}">
                                <i class="fas {{ $stData['fa'] ?? 'fa-circle' }}" data-lucide="{{ $stData['icon'] }}"></i>
                            </div>
                            @if(!$isLast)
                                <div class="bwt-v-line {{ $stepStatus > $stIndex ? 'active' : '' }}"></div>
                            @endif
                        </div>
                        <div class="bwt-v-text-col">
                            <span class="bwt-v-title {{ $isComp ? 'active' : '' }}">{{ $stData['label'] }}</span>
                            <span class="bwt-v-subtext">
                                @if($stIndex === 1)
                                    {{ $formattedCreatedAt }}
                                @elseif($stIndex === $stepStatus)
                                    {{ $formattedUpdatedAt ?? 'In Progress' }}
                                @elseif($isComp)
                                    Completed
                                @else
                                    Pending
                                @endif
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
