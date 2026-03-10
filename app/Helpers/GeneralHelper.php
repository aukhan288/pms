<?php
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

if (!function_exists('getLeadSources')) {
    function getLeadSources(): array
    {
        return [
            'facebook'  => 'Facebook',
            'google'    => 'Google',
            'website'   => 'Website',
            'referral'  => 'Referral',
            'instagram' => 'Instagram',
            'manual'    => 'Manual',
        ];
    }
}

if (!function_exists('leadSourceLabel')) {
    function leadSourceLabel(?string $key): string
    {
        return getLeadSources()[$key] ?? '-';
    }
}

if (!function_exists('getBookingTypes')) {
    function getBookingTypes(): array
    {
        return [
            'survey'        => 'Survey',
            'installation'  => 'Installation',
            'inspection'    => 'Inspection',
            'other'         => 'Other',
        ];
    }
}

if (!function_exists('bookingTypeLabel')) {
    function bookingTypeLabel(?string $key): string
    {
        return getBookingTypes()[$key] ?? '-';
    }
}
if (!function_exists('getBookingStatuses')) {
    function getBookingStatuses(): array
    {
        return [
            1 => ['label' => 'New',       'class' => 'bg-blue-100 text-blue-800'],
            2 => ['label' => 'Conducted', 'class' => 'bg-warning-100 text-warning-800'],
            3 => ['label' => 'Qualified', 'class' => 'bg-green-100 text-green-800'],
            4 => ['label' => 'Failed',    'class' => 'bg-error-100 text-error-800'],
        ];
    }
}



if (!function_exists('bookingStatusLabel')) {
    function bookingStatusLabel(?string $key): string
    {
        return getBookingStatuses()[$key] ?? '-';
    }
}
if (!function_exists('getLeadStatuses')) {
    function getLeadStatuses(): array
    {
        return [
            1 => ['status'=>'To Book', 'color' => '#3b82f6', 'bg' => '#b4d1ff'], // To Book - blue
            2 => ['status'=>'Booked', 'color' => '#10b981', 'bg' => '#d8fff2'], // Booked - green
            3 => ['status'=>'Pending', 'color' => '#f59e0b', 'bg' => '#ffeed0'], // Pending - amber
            4 => ['status'=>'Lost', 'color' => '#ef4444', 'bg' => '#ffc2c2'], // Lost - red
            5 => ['status'=>'No Answer', 'color' => '#9ca3af', 'bg' => '#d7e5ff'], // No Answer - gray
            6 => ['status'=>'Re Opened', 'color' => '#8b5cf6', 'bg' => '#e6dbff'], // Re Opened - purple
            7 => ['status'=>'Rejected', 'color' => '#dc2626', 'bg' => '#ffcdcd'], // Rejected - dark red
        ];
    }
}
if (!function_exists('leadStatusLabel')) {
    function leadStatusLabel(?string $key): string
    {
        return getLeadStatuses()[$key] ?? '-';
    }
}


if (!function_exists('relSelect2Data')) {
    function relSelect2Data(string $type, ?string $search = null): array
    {
        // lead & customer → consents
        if (in_array($type, ['lead', 'customer'])) {

            $query = DB::table('consents')
                ->where('type', $type)
                ->select('id', 'name', 'phone', 'email', 'address', 'city');

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('city', 'like', "%{$search}%");
                });
            }

            return $query->limit(20)->get()->map(fn ($r) => [
                'id'   => $r->id,
                'text' => "{$r->name} | {$r->phone} | {$r->city}",
            ])->toArray();
        }

        // project → stages
        if ($type === 'project') {

            $query = DB::table('stages')
                ->select('id', 'name', 'reference_no', 'status');

            if ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('reference_no', 'like', "%{$search}%");
            }

            return $query->limit(20)->get()->map(fn ($r) => [
                'id'   => $r->id,
                'text' => "{$r->reference_no} | {$r->name}",
            ])->toArray();
        }

        return [];
    }
}

if (!function_exists('getProfilePic')) {
    function getProfilePic(?User $user = null): string
    {
        $user = $user ?? Auth::user();

        $default = asset('images/user.png');

        if (!$user || empty($user->profile_pic)) {
            return $default;
        }

        if (Storage::exists($user->profile_pic)) {
            return Storage::url($user->profile_pic);
        }

        return asset($user->profile_pic);
    }
}



if (!function_exists('assignees')) {
    /**
     * Get users assignable to a booking based on type.
     *
     * @param string $bookingType
     * @return \Illuminate\Support\Collection
     */
    function assignees()
    {
        return User::where('active', 1)->get(['id', 'name']);
    }
}