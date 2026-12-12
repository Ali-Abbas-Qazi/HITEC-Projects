#include <iostream>
#include <string>
using namespace std;
struct Book {
    int id;
    string title;
    string author;
    bool isAvailable;
};

void addBook(Book &book) {
    cout << "Enter book ID: ";
    cin >> book.id;
    cin.ignore(); 
    cout << "Enter book title: ";
    getline(cin, book.title);
    cout << "Enter author name: ";
    getline(cin, book.author);
    cout << endl;
    book.isAvailable = true; 
}

void displayBook(const Book &book) {
    cout << "Book ID: " << book.id << endl;
    cout << "Title: " << book.title << endl;
    cout << "Author: " << book.author << endl;
    cout << "Availability: " << (book.isAvailable ? "Available" : "Not Available") << endl;
    cout << "----------------------\n";
}
void searchBookByTitle(Book books[], int size, const string &title) {
    bool found = false;
    for (int i = 0; i < size; i++) {
        if (books[i].title == title) {
            displayBook(books[i]);
            found = true;
            break;
        }
    }
    if (!found) {
        cout << "Book with title '" << title << "' not found.\n";
    }
}

void updateAvailability(Book &book, bool status) {
    book.isAvailable = status;
}

int main() {
    Book books[1000];
    int bookCount = 0;
    int choice;

    do {
        cout << "Library Management System\n";
        cout << "1. Add a new book\n";
        cout << "2. Search for a book by title\n";
        cout << "3. Display all books\n";
        cout << "4. Update availability status\n";
        cout << "5. Exit\n";
        cout << "Enter your choice: ";
        cin >> choice;

        switch (choice) {
            case 1: {
                if (bookCount < 1000) {
                    addBook(books[bookCount]);
                    bookCount++;
                } else {
                    cout << "Library inventory is full!\n";
                }
                break;
            }
            case 2: {
                cin.ignore(); 
                string searchTitle;
                cout << "Enter the title of the book to search: ";
                getline(cin, searchTitle);
                searchBookByTitle(books, bookCount, searchTitle);
                break;
            }
            case 3: {
                if (bookCount == 0) {
                    cout << "No books in the library.\n";
                } else {
                    for (int i = 0; i < bookCount; i++) {
                        displayBook(books[i]);
                    }
                }
                break;
            }
            case 4: {
                int id;
                bool status;
                cout << "Enter the book ID to update status: ";
                cin >> id;
                cout << "Enter new status (1 for Available, 0 for Not Available): ";
                cin >> status;

                bool found = false;
                for (int i = 0; i < bookCount; i++) {
                    if (books[i].id == id) {
                        updateAvailability(books[i], status);
                        cout << "Availability updated successfully.\n";
                        found = true;
                        break;
                    }
                }
                if (!found) {
                    cout << "Book with ID " << id << " not found.\n";
                }
                break;
            }
            case 5:
                cout << "Program has been terminated.\n";
                break;
            default:
                cout << "Invalid choice. Try again.\n";
        }
    } while (choice != 5);

}