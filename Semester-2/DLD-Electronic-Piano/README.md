# Electronic Piano (555 Timer)

**Course:** Digital Logic Design Lab, Semester 2 (Spring 2025) · **Type:** Hardware (breadboard circuit) · **Built with:** Talal, Musaib and Umer

A six-note electronic piano built from a 555 timer and a handful of discrete parts, with no microcontroller. Each push-button switches a different resistance into the timing circuit, which changes the oscillation frequency and plays a different tone through a speaker.

## How it works

- The NE555 runs in **astable mode**, charging and discharging a capacitor to produce a square wave.
- The period is set by the RC network: T = 0.693 × (R1 + 2R2) × C, and the frequency is f = 1/T.
- A 4.7 kΩ resistor feeds six branches, each with a 1 kΩ resistor and a push-button. Pressing a button changes the effective resistance, and so the note.
- The output on pin 3 goes through a 10 µF capacitor (which blocks DC) to an 8 Ω speaker.

## Components

| Part | Qty |
|---|:---:|
| NE555 timer IC | 1 |
| Push-button (normally open) | 6 |
| 1 kΩ resistor | 6 |
| 4.7 kΩ resistor | 1 |
| 100 nF capacitor | 1 |
| 10 µF electrolytic capacitor | 1 |
| 8 Ω speaker | 1 |
| 9 V supply, breadboard and jumper wires | |

## Files

| File | What it is |
|---|---|
| `Project_Report.pdf` | Report with the circuit diagram, pin connections, theory and results |
