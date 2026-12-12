# Hash Cracker and Password Security Analysis Tool

**Course:** Information Assurance Lab, Semester 4 (Spring 2026) · **Language:** Python 3 (Jupyter) · **Built with:** Talal

A command-line toolkit for auditing password strength. It generates and identifies common hashes, runs dictionary and brute-force attacks against a target hash, rates password strength and charts how long each attack took. It's meant for authorized testing and for showing why weak passwords and fast unsalted hashes fall quickly.

## Features

| Module | How it works |
|---|---|
| Login gate | Simple register/login before the toolkit opens (in-memory, session only) |
| Hash generation | MD5, SHA-1, SHA-256 and SHA-512 with `hashlib` |
| Hash detection | Identifies the algorithm from the digest length (32, 40, 64 or 128 hex characters) |
| Dictionary attack | Streams a wordlist with `mmap`, so large lists don't have to fit in memory |
| Brute-force attack | Tries every lowercase and digit combination up to a chosen length with `itertools.product` |
| Password strength | Scores length, upper and lower case, digits and symbols with regular expressions |
| Performance graph | Logs each attack's time to `results.csv` and plots it with matplotlib |

## Run it

```bash
pip install -r requirements.txt
jupyter notebook hash_cracker.ipynb
```

Run the cells in order. The last cell starts the login menu, and the toolkit opens after a successful login. The dictionary attack reads a file called `wordlist.txt` in the same folder. Any wordlist works (for example `rockyou.txt` renamed); it isn't included here because of its size.

## Security analysis

- Short or predictable passwords fall quickly to automated attacks, especially with fast, unsalted hashes like MD5 and SHA-1.
- `mmap` lets the dictionary attack work through very large wordlists without running out of memory.
- Brute force is limited to lowercase letters and digits on purpose. Adding uppercase and symbols makes the search space grow exponentially, beyond what a single-threaded Python script can handle.

## Limitations and next steps

The login gate keeps credentials in a plain-text, in-memory dictionary, and the tool hashes words without salts. The next step would be storing users in SQLite with bcrypt hashing, and speeding up brute force with multithreading or GPU acceleration.

## Files

| File | What it is |
|---|---|
| `hash_cracker.ipynb` | Full tool |
| `Project_Report.pdf` | Report: design, implementation, results and analysis |
| `Project_Proposal.pdf` | Proposal submitted before development |
