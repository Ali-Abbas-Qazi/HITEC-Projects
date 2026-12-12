# Library Book Inventory (PF Complex Computing Problem)

**Course:** Programming Fundamentals (theory), Semester 1 (Fall 2024) · **Language:** C++ · **Built with:** Musaib and Umer

The theory course's Complex Computing Problem: a book inventory system for a small library, built to a given specification. It uses a `Book` structure (ID, title, author, availability) and an array that holds up to 1000 books.

This is separate from the [lab semester project](../PF-Library-Management-System), which was a larger library system built for the PF lab.

## Features

- Add a new book
- Search for a book by title
- Display every book
- Update a book's availability

The required functions are `addBook`, `displayBook`, `searchBookByTitle` and `updateAvailability`, each taking a `Book` by reference where it needs to change it.

## Run it

```bash
g++ library_book_inventory.cpp -o inventory
./inventory
```

## Files

| File | What it is |
|---|---|
| `library_book_inventory.cpp` | Final version, with clearer prompts and formatted output |
| `library_book_inventory_basic.cpp` | First working version |
| `CCP_Report.pdf` | Problem statement, code walkthrough and output screenshots |
