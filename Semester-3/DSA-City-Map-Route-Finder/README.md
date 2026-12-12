# City Map Route Finder

**Course:** Data Structures and Algorithms Lab, Semester 3 (Fall 2025) · **Language:** C++ · **Built with:** Musaib and Ameer

A console route planner for 15 Pakistani cities (Karachi, Lahore, Islamabad, Peshawar, Quetta, Gilgit and others) joined by 20 roads. You pick a start city, a destination and an average speed, and it finds the shortest route with Dijkstra's algorithm.

It goes a bit further than distance. Each road has a type (motorway, highway or local) and a traffic level (low, moderate, high or jammed), so the program also estimates:

- travel time, slowed down by traffic on each leg
- fuel used, from a km/L figure that drops on local roads and at very low or very high speeds (a rough drag model)
- fuel cost at PKR 280 per litre of petrol

The result prints as a table, one row per road on the route, with totals at the bottom.

## Data structures used

| Structure | Where |
|---|---|
| Graph (adjacency list) | Cities and the roads between them |
| Priority queue (min-heap) | Picking the next closest city in Dijkstra's algorithm |
| Parent array | Rebuilding the route by walking back from the destination |
| Enums | Traffic levels and road types |

## Run it

```bash
g++ -std=c++17 -O2 city_map_route_finder.cpp -o route_finder
./route_finder
```

Enter city IDs between 1 and 15 and a speed between 40 and 160 km/h when asked.
