# Pattern and Sequence Generator (x86 Assembly)

**Course:** Computer Organization and Assembly Language (lab project and theory CCP), Semester 4 (Spring 2026) · **Language:** x86 assembly (FASM) · **Built with:** Musaib and Ameer

An interactive console program written entirely in 32-bit x86 assembly. It shows a menu, reads a key press, asks for a size, then draws the chosen pattern or number sequence. There is no high-level language anywhere: loop counters live in registers, every decision is a flag comparison, and every call goes through the stack.

The same project was submitted for both the COAL lab (semester project) and the COAL theory course (Complex Computing Problem).

## What it draws

| Option | Output |
|:---:|---|
| 1 | Standard triangle |
| 2 | Inverted triangle |
| 3 | Hollow square |
| 4 | Solid square |
| 5 | Number cascade (1, 12, 123) |
| 6 | Alphabet cascade (A, AB, ABC) |
| 7 | Even number cascade (2, 24, 246) |
| 8 | Odd number cascade (1, 13, 135) |
| 9 | Exit |

Input is validated, so anything outside 1 to 9 is rejected and the menu comes back.

## Concepts used

- Register management for loop counters, row and column tracking
- Stack operations (`push`/`pop`) to save state across nested loops and calls
- Control flow with `cmp`, conditional jumps and CPU flags
- Calls into `msvcrt` (`printf`, `_getch`, `system`) through FASM's `win32a.inc` import macros

## Build and run (Windows)

1. Download [FASM](https://flatassembler.net/) for Windows.
2. Open `pattern_sequence_generator.asm` in the FASM editor and press **Ctrl+F9** (or run `fasm pattern_sequence_generator.asm` from the command line).
3. Run the resulting `.exe` in a console.

## Files

| File | What it is |
|---|---|
| `pattern_sequence_generator.asm` | Full source code |
| `Project_Report.pdf` | Report covering the design, COAL concepts and screenshots |
| `Project_Proposal.pdf` | Proposal submitted before development |
