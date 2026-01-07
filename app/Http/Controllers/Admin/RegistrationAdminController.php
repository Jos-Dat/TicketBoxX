 <?php

// namespace App\Http\Controllers\Admin;

// use App\Http\Controllers\Controller;
// use App\Models\Ticket;
// use Symfony\Component\HttpFoundation\StreamedResponse;
// use Illuminate\Http\Request;


// class RegistrationAdminController extends Controller
// {
    
//    public function index(request $request)
//     {
//         $search = $request->input('search');
//         $query = Ticket::with(['order.event'])-> orderby('created_at', 'desc');
//         // nếu có từ khóa tìm kiếm thì lọc thêm 
//         if(!empty ($search)){
//             $query->where(function($q) use ($search){
//                 $q->where('user_name', 'like', "%{$search}%")
//                  ->orWhere('user_email', 'like', "%{$search}%");
//             });
//         }

//         $tickets = $query->paginate(20);
//         return view('admin.registrations.index', compact('tickets'));
//     }
     

//     public function export(Request $request)
//     {
//         // Chức năng xuất CSV 
//         $tickets = Ticket::with(['order.event'])->orderBy('created_at', 'desc')->get();
//         $callback = function() use ($tickets) {
//             $handle = fopen('php://output', 'w');
//             // Header
//             fputcsv($handle, ['Ticket ID', 'Event', 'User Name', 'User Email', 'Seat', 'Checked In At', 'Created At']);
          
//             foreach ($tickets as $ticket) {
//                 fputcsv($handle , [
//                     $ticket->id,
//                     $ticket->order->event->title ?? '',
//                     $ticket->user_name,
//                     $ticket->user_email,
//                 $ticket->seat ?-> seat_code?? '',
//                     $ticket->checked_in_at,
//                     $ticket->created_at,
                
//                 ]);
//             }
//             fclose($handle);
//         };
//         return response()->stream($callback, 200, [
//             'Content-Type' => 'text/csv',
//             'Content-Disposition' => 'attachment; filename="ticket.csv"',
//         ]);
//     }
// } 