@props(['activities'])

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Recent Activities</h3>
        <div class="card-tools">
            <span class="badge badge-primary">{{ count($activities) }} New</span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover">
                <tbody>
                    @forelse($activities as $activity)
                        <tr>
                            <td class="text-nowrap">
                                <i class="fas {{ 
                                    $activity['type'] === 'enrollment' ? 'fa-user-plus text-success' : 
                                    ($activity['type'] === 'result' ? 'fa-chart-line text-info' : 'fa-calendar-check text-warning')
                                }} mr-2"></i>
                                {{ $activity['message'] }}
                            </td>
                            <td class="text-right text-muted">
                                {{ $activity['time']->diffForHumans() }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted py-3">No recent activities</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer text-center">
        <a href="#" class="btn btn-sm btn-link">View All Activities</a>
    </div>
</div>
