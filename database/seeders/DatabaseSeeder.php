<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Book;
use App\Models\Member;
use App\Models\BorrowRecord;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Categories
        $categories = [
            ['name' => 'Fiction', 'description' => 'Fictional stories and novels'],
            ['name' => 'Non-Fiction', 'description' => 'Educational and informational books'],
            ['name' => 'Science', 'description' => 'Science and technology books'],
            ['name' => 'History', 'description' => 'Historical books and biographies'],
            ['name' => 'Self-Help', 'description' => 'Self-improvement and development books'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Books
        $books = [
            ['title' => 'The Great Gatsby', 'author' => 'F. Scott Fitzgerald', 'isbn' => '9780743273565', 'category_id' => 1, 'published_date' => '1925-04-10', 'quantity' => 5, 'description' => 'A classic American novel'],
            ['title' => 'To Kill a Mockingbird', 'author' => 'Harper Lee', 'isbn' => '9780061120084', 'category_id' => 1, 'published_date' => '1960-07-11', 'quantity' => 3, 'description' => 'An American classic'],
            ['title' => '1984', 'author' => 'George Orwell', 'isbn' => '9780451524935', 'category_id' => 1, 'published_date' => '1949-06-08', 'quantity' => 4, 'description' => 'A dystopian novel'],
            ['title' => 'Sapiens', 'author' => 'Yuval Noah Harari', 'isbn' => '9780062316097', 'category_id' => 2, 'published_date' => '2014-09-04', 'quantity' => 6, 'description' => 'A brief history of humankind'],
            ['title' => 'Cosmos', 'author' => 'Carl Sagan', 'isbn' => '9780345339638', 'category_id' => 3, 'published_date' => '1980-09-01', 'quantity' => 2, 'description' => 'A journey through space and time'],
            ['title' => 'A Brief History of Time', 'author' => 'Stephen Hawking', 'isbn' => '9780553380163', 'category_id' => 3, 'published_date' => '1988-04-01', 'quantity' => 3, 'description' => 'Explores the universe'],
            ['title' => 'The Silk Roads', 'author' => 'Peter Frankopan', 'isbn' => '9781596916715', 'category_id' => 4, 'published_date' => '2015-09-15', 'quantity' => 2, 'description' => 'A new history of the world'],
            ['title' => 'Thinking, Fast and Slow', 'author' => 'Daniel Kahneman', 'isbn' => '9780374275631', 'category_id' => 5, 'published_date' => '2011-10-25', 'quantity' => 4, 'description' => 'Understanding decision making'],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }

        // Create Members
        $members = [
            ['name' => 'John Doe', 'email' => 'john@example.com', 'phone' => '123-456-7890', 'address' => '123 Main St, City, State', 'membership_date' => now()->subMonths(6), 'status' => 'active'],
            ['name' => 'Jane Smith', 'email' => 'jane@example.com', 'phone' => '098-765-4321', 'address' => '456 Oak Ave, Town, State', 'membership_date' => now()->subMonths(3), 'status' => 'active'],
            ['name' => 'Robert Johnson', 'email' => 'robert@example.com', 'phone' => '555-123-4567', 'address' => '789 Pine Rd, Village, State', 'membership_date' => now()->subMonths(1), 'status' => 'active'],
            ['name' => 'Maria Garcia', 'email' => 'maria@example.com', 'phone' => '555-987-6543', 'address' => '321 Elm St, City, State', 'membership_date' => now()->subDays(15), 'status' => 'active'],
        ];

        foreach ($members as $member) {
            Member::create($member);
        }

        // Create Sample Borrow Records
        $borrowRecords = [
            ['book_id' => 1, 'member_id' => 1, 'borrow_date' => now()->subDays(10), 'due_date' => now()->addDays(4), 'return_date' => null],
            ['book_id' => 2, 'member_id' => 2, 'borrow_date' => now()->subDays(20), 'due_date' => now()->subDays(6), 'return_date' => null],
            ['book_id' => 3, 'member_id' => 3, 'borrow_date' => now()->subDays(5), 'due_date' => now()->addDays(9), 'return_date' => null],
            ['book_id' => 4, 'member_id' => 4, 'borrow_date' => now()->subDays(15), 'due_date' => now()->subDays(1), 'return_date' => now()],
            ['book_id' => 5, 'member_id' => 1, 'borrow_date' => now()->subDays(3), 'due_date' => now()->addDays(11), 'return_date' => null],
        ];

        foreach ($borrowRecords as $borrow) {
            BorrowRecord::create($borrow);
        }
    }
}
