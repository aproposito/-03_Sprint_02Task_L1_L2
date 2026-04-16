# Sprint 3 — Patrones de Diseño en PHP

Ejercicios de patrones de diseño GoF implementados en PHP. Curso Full Stack PHP 2025–2026.

Repositorio: [aproposito/-03_Sprint_02Task_L1_L2](https://github.com/aproposito/-03_Sprint_02Task_L1_L2.git)

## Estructura

```
02Task_L1/
├── 02Task_L1_E1/
│   ├── Singleton/     → Patrón Singleton
│   └── DI/            → Inyección de dependencias
└── 02Task_L2_E1/
    ├── Adapter/       → Patrón Adapter
    └── Facade/        → Patrón Facade
```

---

## L1_E1 · Singleton

Garantiza que una clase tenga una única instancia durante toda la ejecución.

**Clases:** `Tigger`

**Concepto:** constructor privado e instanciación controlada mediante el método estático `getInstance()`. El contador `roarCounter` demuestra que el estado persiste entre llamadas porque siempre se reutiliza la misma instancia.

```bash
php 02Task_L1_E1/Singleton/index.php
```

---

## L1_E1 · DI — Inyección de dependencias

Demostración de inyección de dependencias por constructor en un escenario cotidiano: una persona que sale de casa con sus pertenencias.

**Clases:** `Person`, `HouseKey`, `Wallet`, `SmartPhone`, `TransportCard`, `VehicleKey`, `Bike`, `Car`

**Concepto:** `Person` no crea sus dependencias internamente, las recibe todas por constructor. Esto desacopla la clase de las implementaciones concretas y facilita los tests.

```bash
php 02Task_L1_E1/DI/index.php
```

---

## L2_E1 · Adapter

Hace que dos interfaces incompatibles puedan trabajar juntas sin modificar el código original.

**Clases:** `BirdInterface`, `Duck`, `Turkey`, `TurkeyAdapter`

**Concepto:** `TurkeyAdapter` envuelve un objeto `Turkey` e implementa `BirdInterface`, traduciendo la llamada a `quack()` en `gobble()`. El cliente trabaja siempre con `BirdInterface` sin saber que hay un pavo detrás.

```bash
php 02Task_L2_E1/Adapter/index.php
```

---

## L2_E1 · Facade

Proporciona una interfaz simplificada sobre un subsistema con múltiples pasos internos.

**Clases:** `ManualDishWasher`, `AutomaticDishWasherFacade`

**Concepto:** `AutomaticDishWasherFacade` orquesta internamente los pasos de `ManualDishWasher` (añadir jabón, llenar agua, lavar, vaciar…). El cliente solo invoca métodos simples de la fachada.

```bash
php 02Task_L2_E1/Facade/index.php
```

---

## Patrones aplicados

| Ejercicio | Patrón | Descripción |
|-----------|--------|-------------|
| Singleton — Tigger | Singleton | Una única instancia global con estado persistente |
| DI — Person | Dependency Injection | Dependencias inyectadas por constructor |
| Adapter — Duck/Turkey | Adapter | Adaptación de interfaz incompatible sin modificar el original |
| Facade — DishWasher | Facade | Interfaz simplificada sobre un subsistema complejo |

**Requisitos:** PHP 8.0+

---

> **Nota:** El recurso en castellano del tema 2 — *Inyección de dependencias en PHP. Guía para entender e implementar el patrón de la inyección de dependencias en PHP* de [aulab.es](https://aulab.es/) no está operativo.
