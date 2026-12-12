# Assignment Management System

**Course:** Object-Oriented Programming, Semester 2 (Spring 2025) · **Language:** Java (Swing) · **Built with:** Talal

A small system for handing out and collecting assignments, written twice: once as a console program and once with a Swing GUI.

There are two modes. In **student mode** you enter your name and registration number, pick an assignment, answer its questions and submit. The answers are saved to a text file such as `Assignment_01.txt`. In **teacher mode** you open those files to read and grade the submissions.

| File | Version |
|---|---|
| `AssignmentSystem.java` | Console, menu driven |
| `AssignmentSystemGUI.java` | Swing windows for the same two modes |
| `Lab_Project_Report.pdf` | Lab semester project report |
| `CCP_Report.pdf` | Report for the theory course's Complex Computing Problem, which used the same system |

It covers the main OOP course topics: classes and static members, file I/O with exception handling, and GUI event listeners.

## Run it

```bash
javac AssignmentSystem.java && java AssignmentSystem
javac AssignmentSystemGUI.java && java AssignmentSystemGUI
```
