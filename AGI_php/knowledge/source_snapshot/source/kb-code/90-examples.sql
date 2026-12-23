-- Эталоны из docs/code-mode/cipher/examples/01-STOCK.md.
-- Файлы в expect генерации: строка «=== путь», затем содержимое файла с конечным переводом строки.
-- stock-graph имеет kind import как фикстура графа для emit; это не эталон импорта исходного кода.
REPLACE INTO rcx_example (id,kind,input,lang,expect,note) VALUES
('stock-graph','import','#rcx 1 p=1 v=12 lv=2 lang=java,cpp,py
M1 -
T2 r M1
V3 f T2 str
V4 f T2 str
V5 f T2 i32
T11 e M1
E12 T11
E13 T11
E14 T11
T6 c M1
V16 k T6 i32 =5
V7 f T6 map<str,T2>
F8 m T6 ($1:T2) { V7[$1.V3] = $1 }
F9 m T6 ($1:str, $2:i32) -> bool {
 $3 = V7.get($1)
 if $3 == nil || $3.V5 < $2 { return false }
 V7[$1] = $3 with (V5: $3.V5 - $2)
 return true
}
F10 m T6 () -> i32 {
 $1 = 0
 for $2 in V7.values { $1 += $2.V5 }
 return $1
}
F15 m T6 ($1:str) -> T11 {
 $2 = V7.get($1)
 if $2 == nil || $2.V5 == 0 { return E14 }
 if $2.V5 < V16 { return E13 }
 return E12
}',NULL,'#rcx 1 p=1 v=12 lv=2 lang=java,cpp,py
M1 -
T2 r M1
V3 f T2 str
V4 f T2 str
V5 f T2 i32
T11 e M1
E12 T11
E13 T11
E14 T11
T6 c M1
V16 k T6 i32 =5
V7 f T6 map<str,T2>
F8 m T6 ($1:T2) { V7[$1.V3] = $1 }
F9 m T6 ($1:str, $2:i32) -> bool {
 $3 = V7.get($1)
 if $3 == nil || $3.V5 < $2 { return false }
 V7[$1] = $3 with (V5: $3.V5 - $2)
 return true
}
F10 m T6 () -> i32 {
 $1 = 0
 for $2 in V7.values { $1 += $2.V5 }
 return $1
}
F15 m T6 ($1:str) -> T11 {
 $2 = V7.get($1)
 if $2 == nil || $2.V5 == 0 { return E14 }
 if $2.V5 < V16 { return E13 }
 return E12
}',NULL),
('stock-delta','delta','#rcx 1 p=1 v=12
+F500 m T6 ($1:str) -> bool { return V7.del($1) }
=F500 remove | Удалить
=F500$1 sku
=F9 withdraw
#end',NULL,'#ok v=13 +1 ~0 -0 =3',NULL),
('stock-java','emit','stock-graph','java','=== src/main/java/store/Item.java
// Создано МИР RCX из проекта 1, версия 12. Правки — через Риту или с повторным разбором.
package store;

/** Позиция на складе: артикул, название, количество */
public record Item(String sku, String title, int qty) {
}
=== src/main/java/store/Status.java
// Создано МИР RCX из проекта 1, версия 12. Правки — через Риту или с повторным разбором.
package store;

public enum Status {
    OK,
    LOW,
    EMPTY
}
=== src/main/java/store/Stock.java
// Создано МИР RCX из проекта 1, версия 12. Правки — через Риту или с повторным разбором.
package store;

import java.util.HashMap;
import java.util.Map;

/** Остатки товаров по артикулам */
public class Stock {
    public static final int LOW_LIMIT = 5;

    private final Map<String, Item> items = new HashMap<>();

    public void add(Item item) {
        items.put(item.sku(), item);
    }

    public boolean take(String sku, int count) {
        Item item = items.get(sku);
        if (item == null || item.qty() < count) {
            return false;
        }
        items.put(sku, new Item(item.sku(), item.title(), item.qty() - count));
        return true;
    }

    public int total() {
        int sum = 0;
        for (Item item : items.values()) {
            sum += item.qty();
        }
        return sum;
    }

    public Status statusOf(String sku) {
        Item item = items.get(sku);
        if (item == null || item.qty() == 0) {
            return Status.EMPTY;
        }
        if (item.qty() < LOW_LIMIT) {
            return Status.LOW;
        }
        return Status.OK;
    }
}
',NULL),
('stock-cpp','emit','stock-graph','cpp','=== src/cpp/store.h
// Создано МИР RCX из проекта 1, версия 12. Правки — через Риту или с повторным разбором.
#pragma once

#include <cstdint>
#include <ostream>
#include <string>
#include <unordered_map>

namespace store {

/// Позиция на складе: артикул, название, количество
struct Item {
  std::string sku;
  std::string title;
  int32_t qty = 0;

  bool operator==(const Item&) const = default;
};

std::ostream& operator<<(std::ostream& os, const Item& item);

enum class Status { kOk, kLow, kEmpty };

/// Остатки товаров по артикулам
class Stock {
 public:
  static constexpr int32_t kLowLimit = 5;

  void Add(const Item& item);
  bool Take(const std::string& sku, int32_t count);
  int32_t Total() const;
  Status StatusOf(const std::string& sku) const;

 private:
  std::unordered_map<std::string, Item> items_;
};

}  // namespace store
=== src/cpp/store.cc
// Создано МИР RCX из проекта 1, версия 12. Правки — через Риту или с повторным разбором.
#include "store.h"

#include <optional>

#include "rcx_rt.h"

namespace store {

std::ostream& operator<<(std::ostream& os, const Item& item) {
  return os << "Item{sku=" << item.sku << ", title=" << item.title << ", qty=" << item.qty << "}";
}

void Stock::Add(const Item& item) {
  items_[item.sku] = item;
}

bool Stock::Take(const std::string& sku, int32_t count) {
  std::optional<Item> item = rcx::get(items_, sku);
  if (!item || item->qty < count) {
    return false;
  }
  items_[sku] = Item{item->sku, item->title, item->qty - count};
  return true;
}

int32_t Stock::Total() const {
  int32_t sum = 0;
  for (const auto& [key, item] : items_) {
    sum += item.qty;
  }
  return sum;
}

Status Stock::StatusOf(const std::string& sku) const {
  std::optional<Item> item = rcx::get(items_, sku);
  if (!item || item->qty == 0) {
    return Status::kEmpty;
  }
  if (item->qty < kLowLimit) {
    return Status::kLow;
  }
  return Status::kOk;
}

}  // namespace store
=== src/cpp/rcx_rt.h
// Опора МИР RCX, версия 1. Создано автоматически, не править.
#pragma once

#include <optional>

namespace rcx {

template <class Map, class Key>
std::optional<typename Map::mapped_type> get(const Map& map, const Key& key) {
  auto it = map.find(key);
  if (it == map.end()) return std::nullopt;
  return it->second;
}

}  // namespace rcx
',NULL),
('stock-py','emit','stock-graph','py','=== py/store.py
# Создано МИР RCX из проекта 1, версия 12. Правки — через Риту или с повторным разбором.
from dataclasses import dataclass, replace
from enum import Enum, auto
from typing import Final


@dataclass(frozen=True)
class Item:
    """Позиция на складе: артикул, название, количество"""

    sku: str
    title: str
    qty: int


class Status(Enum):
    OK = auto()
    LOW = auto()
    EMPTY = auto()


class Stock:
    """Остатки товаров по артикулам"""

    LOW_LIMIT: Final[int] = 5

    def __init__(self) -> None:
        self._items: dict[str, Item] = {}

    def add(self, item: Item) -> None:
        self._items[item.sku] = item

    def take(self, sku: str, count: int) -> bool:
        item = self._items.get(sku)
        if item is None or item.qty < count:
            return False
        self._items[sku] = replace(item, qty=item.qty - count)
        return True

    def total(self) -> int:
        sum_ = 0
        for item in self._items.values():
            sum_ += item.qty
        return sum_

    def status_of(self, sku: str) -> Status:
        item = self._items.get(sku)
        if item is None or item.qty == 0:
            return Status.EMPTY
        if item.qty < Stock.LOW_LIMIT:
            return Status.LOW
        return Status.OK
',NULL);
