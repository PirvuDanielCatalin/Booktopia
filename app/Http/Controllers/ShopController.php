<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Mail;

class ShopController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->only('control_panel');
        $this->middleware('isAdminOrPartner')->only('control_panel');
    }

    public function index(Request $request)
    {
        $books = Book::where('inShop', '1')->inRandomOrder()->paginate(10);
        $categories = Category::all();
        return view('general.shop-products',
            [
                'books' => $books,
                'categories' => $categories,
            ]);
    }

    public function filters(Request $request)
    {
        $books = Book::where('inShop', '1');
        $categories = Category::all();

        $price_filters_panel = $request->input('price_filters_panel', []);
        $category_filters_panel = $request->input('category_filters_panel', []);

        if (!is_array($price_filters_panel)) {
            $price_filters_panel = [$price_filters_panel];
        }
        if (!is_array($category_filters_panel)) {
            $category_filters_panel = [$category_filters_panel];
        }

        // The only filter values the UI can produce; everything else is ignored.
        $allowed_price_filters = [
            '< 30' => ['<', 30],
            'BETWEEN 30 AND 60' => ['BETWEEN', 30, 60],
            'BETWEEN 60 AND 100' => ['BETWEEN', 60, 100],
            '> 100' => ['>', 100],
        ];

        $price_filters_applied = [];
        foreach ($price_filters_panel as $filter_value) {
            if (array_key_exists($filter_value, $allowed_price_filters)) {
                $price_filters_applied[] = $allowed_price_filters[$filter_value];
            }
        }

        foreach ($price_filters_applied as $price_filter) {
            if ($price_filter[0] === 'BETWEEN') {
                $books->orWhereBetween('books.price', [$price_filter[1], $price_filter[2]]);
            } else {
                $books->orWhere('books.price', $price_filter[0], $price_filter[1]);
            }
        }

        if (count($category_filters_panel) > 0) {
            $books = $books
                ->join('books_categories', 'books.book_id', '=', 'books_categories.book_id')
                ->join('categories', 'books_categories.category_id', '=', 'categories.category_id')
                ->whereIn('categories.name', $category_filters_panel);
        }

        $books = $books->inRandomOrder()->paginate(10);

        return view('general.shop-products',
            ['books' => $books,
                'categories' => $categories,
                'price_filters' => $price_filters_panel,
                'category_filters' => $category_filters_panel]);
    }

    public function search(Request $request)
    {
        $books = Book::where('inShop', '1')->where('title', 'like', '%' . $request->search . '%')->paginate(1000);
        $categories = Category::all();
        return view('general.shop-products', ['books' => $books, 'categories' => $categories]);
    }

    public function control_panel()
    {
        return view('general.control-panel');
    }

    public function shopping_cart(Request $request)
    {
        $session_shop = $request->session()->get('shopping_cart');

        $session_errors = $request->session()->get('errors');
        if (isset($session_errors)) {
            $session_errors = $session_errors->getBag('default');
        }

        $session = [];
        if (isset($request->shopping_cart)) {
            $session = json_decode(rawurldecode($request->shopping_cart), true);
            $session_shop = $request->shopping_cart;
        } else if (isset($session_shop)) {
            $session = json_decode(rawurldecode($session_shop), true);
        }

        $products = [];
        foreach (array_keys($session) as $product) {
            $id = preg_replace('/\D/', '', $product); // Extract the book id from session key
            $products[$id]['book'] = Book::find($id);
            $products[$id]['quantity'] = intval($session[$product]);
        }

        return view('general.shopping-cart',
            [
                'products' => $products,
                'shopping_cart' => $session_shop,
                'errors' => $session_errors,
            ]);
    }

    public function contact(Request $request)
    {
        return view('helpers.Surprise');
    }

    public function contactemail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'text' => 'required|string|max:5000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator->errors())->withInput();
        }

        $subject = $request->subject;
        $email = $request->email;
        $text = $request->text;

        Mail::send('helpers.email_format', ['text' => $text], function ($message) use ($subject, $email) {
            $message->subject($subject)
                ->from($email)
                ->to('booktopia.contact@gmail.com', 'Booktopia');
        });

        return back();
    }

    public function show_large_map()
    {
        return view('general.large-map');
    }
}
