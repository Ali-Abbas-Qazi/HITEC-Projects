# Library Management System

**Course:** Programming Fundamentals, Semester 1 (Fall 2024) · **Language:** C++

My first semester project: a menu-driven console program for running a small library. You can add books, list them all, search by title and mark a book as borrowed or available.

Each book is a `struct` (ID, title, author, availability) stored in an array. The program reads input with `cin` and `getline`, so titles with spaces work.

## Run it

```bash
g++ library_management_system.cpp -o library
./library
```

`Project_Report.pdf` is the report submitted with the project.
