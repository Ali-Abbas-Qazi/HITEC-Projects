# HITEC Campus Network Design (Cisco Packet Tracer)

**Course:** Computer Networks Lab (Complex Computing Problem), Semester 4 (Spring 2026) · **Tool:** Cisco Packet Tracer · **Built with:** Talal

A full campus network for HITEC University, designed and tested in Cisco Packet Tracer. It covers five departments, a central server farm and wireless access, with each department on its own VLAN.

## Design

| VLAN | Area | Subnet |
|:---:|---|---|
| 10 | Computer Science department | 192.168.10.0/24 |
| 20 | Electrical Engineering department | 192.168.20.0/24 |
| 30 | Library | 192.168.30.0/24 |
| 40 | Management | 192.168.40.0/24 |
| 50 | Israr Block | 192.168.50.0/24 |
| 99 | Server farm | 192.168.99.0/24 |

- **Topology:** hierarchical star, with access switches feeding multilayer core switches and a campus edge router
- **Inter-VLAN routing:** router-on-a-stick with a subinterface and gateway (`.1`) for each VLAN
- **Servers (VLAN 99):** DHCP (`192.168.99.2`) hands out addresses to every department, DNS (`192.168.99.3`) resolves internal names, and a mail server (`192.168.99.4`) handles internal email
- **Wireless:** access points for mobile users
- **Growth:** spare subnets reserved for future areas such as hostels

Connectivity was verified with ping tests between departments and to each server. The results and screenshots are in the report.

## Files

| File | What it is |
|---|---|
| `Project_Report.pdf` | Full report: topology, addressing, VLAN mapping, server configuration and ping verification |
