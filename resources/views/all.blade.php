@if($product->status === 'approved')
    <a href="{{ route('course.detail', $product->id) }}" class="btn btn-sm btn-primary mb-0">
        View Product
    </a>
    <a href="{{ route('user.course.purchased', $product->id) }}" class="btn btn-sm btn-info mb-0">
        View Product Content
    </a>
@else
    @if($product->status === 'pending')
        <span class="badge bg-warning text-dark">Pending Approval</span>
    @elseif($product->status === 'rejected')
        <span class="badge bg-danger">Rejected</span>
    @endif
@endif
