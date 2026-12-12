# Insider Threat Detection Tool

**Course:** Information Security, Semester 3 (Fall 2025) · **Language:** Python 3 · **Built with:** Musaib

A small "mini SOC" script that catches anyone touching files they have no reason to open. It plants decoy files that look valuable (`salary_records.txt`, `admin_passwords.txt`, `confidential_plan.txt`), watches the folder, and raises an alert the moment one of them is created, modified or deleted.

Nobody legitimate should ever open these files, so any access is a strong signal. The idea is the same as honeytokens and canary files in a real SOC, and the per-event hash is a basic form of file integrity monitoring.

## What each alert records

| Field | Source |
|---|---|
| Event type | `CREATED`, `MODIFIED` or `DELETED`, from the watchdog observer |
| User | `getpass.getuser()` |
| File path | The decoy that was touched |
| SHA-256 hash | Hash of the file at the time of the event (`FILE DELETED` if it is gone) |
| Timestamp | Local time of the event |

Alerts print to the console and are appended to `insider_threat_log.txt`, so there is a record to review afterwards.

## Run it

```bash
pip install watchdog
python insider_threat_detection.py
```

The script creates the `Decoy_Files/` folder on first run, then monitors it until you press Ctrl+C. Open, edit or delete one of the decoy files in another window to trigger an alert.

## Limitations

It watches one folder and only reports file events, so it can't tell a read from an open-and-close on most systems, and it trusts the local username. A real deployment would forward these events to a SIEM (Wazuh, Splunk) and correlate them with logon data.

## Files

| File | What it is |
|---|---|
| `insider_threat_detection.py` | The monitoring script |
| `requirements.txt` | Python dependency (`watchdog`) |
| `Project_Report.pdf` | Semester project report |
