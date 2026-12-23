-- Опора из docs/code-mode/cipher/examples/01-STOCK.md, раздел 4.
CREATE TABLE IF NOT EXISTS rcx_runtime (
  lang VARCHAR(8) NOT NULL, name VARCHAR(80) NOT NULL,
  version INTEGER NOT NULL, part VARCHAR(8) NOT NULL, text TEXT NOT NULL,
  PRIMARY KEY (lang, name, version, part)
);
REPLACE INTO rcx_runtime (lang,name,version,part,text) VALUES
('cpp','rcx_rt.h',1,'head','// Опора МИР RCX, версия 1. Создано автоматически, не править.
#pragma once

#include <optional>

namespace rcx {

'),
('cpp','rcx_rt.h',1,'tail','}  // namespace rcx
'),
('cpp','rcx::get',1,'helper','template <class Map, class Key>
std::optional<typename Map::mapped_type> get(const Map& map, const Key& key) {
  auto it = map.find(key);
  if (it == map.end()) return std::nullopt;
  return it->second;
}

'),
('cpp','rcx::index',1,'helper','}  // namespace rcx
#include <algorithm>
#include <iterator>
#include <string>
namespace rcx {
template <class Container, class Value>
int index(const Container& items, const Value& value) {
  auto it = std::find(items.begin(), items.end(), value);
  return it == items.end() ? -1 : static_cast<int>(std::distance(items.begin(), it));
}
inline int index(const std::string& text, const std::string& value) {
  auto pos = text.find(value);
  return pos == std::string::npos ? -1 : static_cast<int>(pos);
}
inline int index(const std::string& text, const char* value) {
  return index(text, std::string(value));
}
inline int index(const std::string& text, char value) {
  auto pos = text.find(value);
  return pos == std::string::npos ? -1 : static_cast<int>(pos);
}

'),
('cpp','rcx::remove_at',1,'helper','template <class List>
typename List::value_type remove_at(List& items, int index) {
  typename List::value_type value = items.at(index);
  items.erase(items.begin() + index);
  return value;
}

'),
('cpp','rcx::keys',1,'helper','}  // namespace rcx
#include <unordered_set>
namespace rcx {
template <class Map>
std::unordered_set<typename Map::key_type> keys(const Map& map) {
  std::unordered_set<typename Map::key_type> result;
  for (const auto& entry : map) result.insert(entry.first);
  return result;
}

'),
('cpp','rcx::values',1,'helper','}  // namespace rcx
#include <vector>
namespace rcx {
template <class Map>
std::vector<typename Map::mapped_type> values(const Map& map) {
  std::vector<typename Map::mapped_type> result;
  for (const auto& entry : map) result.push_back(entry.second);
  return result;
}

'),
('cpp','rcx::lower',1,'helper','}  // namespace rcx
#include <algorithm>
#include <cctype>
#include <string>
namespace rcx {
inline std::string lower(std::string text) {
  std::transform(text.begin(), text.end(), text.begin(), [](unsigned char c) { return std::tolower(c); });
  return text;
}

'),
('cpp','rcx::upper',1,'helper','}  // namespace rcx
#include <algorithm>
#include <cctype>
#include <string>
namespace rcx {
inline std::string upper(std::string text) {
  std::transform(text.begin(), text.end(), text.begin(), [](unsigned char c) { return std::toupper(c); });
  return text;
}

'),
('cpp','rcx::trim',1,'helper','}  // namespace rcx
#include <cctype>
#include <string>
namespace rcx {
inline std::string trim(const std::string& text) {
  auto first = text.find_first_not_of(" \t\n\r\f\v");
  if (first == std::string::npos) return "";
  return text.substr(first, text.find_last_not_of(" \t\n\r\f\v") - first + 1);
}

'),
('cpp','rcx::replace',1,'helper','}  // namespace rcx
#include <string>
namespace rcx {
inline std::string replace(std::string text, const std::string& from, const std::string& to) {
  if (from.empty()) {
    std::string result = to;
    for (char c : text) { result += c; result += to; }
    return result;
  }
  std::string::size_type pos = 0;
  while ((pos = text.find(from, pos)) != std::string::npos) {
    text.replace(pos, from.size(), to);
    pos += to.size();
  }
  return text;
}

'),
('cpp','rcx::split',1,'helper','}  // namespace rcx
#include <stdexcept>
#include <string>
#include <vector>
namespace rcx {
inline std::vector<std::string> split(const std::string& text, const std::string& separator) {
  if (separator.empty()) throw std::invalid_argument("empty separator");
  std::vector<std::string> result;
  std::string::size_type start = 0, pos;
  while ((pos = text.find(separator, start)) != std::string::npos) {
    result.push_back(text.substr(start, pos - start));
    start = pos + separator.size();
  }
  result.push_back(text.substr(start));
  return result;
}

'),
('cpp','rcx::slice',1,'helper','}  // namespace rcx
#include <stdexcept>
namespace rcx {
template <class List>
List slice(const List& items, int start, int end) {
  if (start < 0 || end < start || static_cast<typename List::size_type>(end) > items.size())
    throw std::out_of_range("invalid slice bounds");
  return List(items.begin() + start, items.begin() + end);
}

'),
('cpp','rcx::set_union',1,'helper','template <class Set>
Set set_union(const Set& a, const Set& b) {
  Set result = a;
  result.insert(b.begin(), b.end());
  return result;
}

'),
('cpp','rcx::set_intersect',1,'helper','template <class Set>
Set set_intersect(const Set& a, const Set& b) {
  Set result;
  for (const auto& value : a) if (b.contains(value)) result.insert(value);
  return result;
}

'),
('cpp','rcx::set_difference',1,'helper','template <class Set>
Set set_difference(const Set& a, const Set& b) {
  Set result;
  for (const auto& value : a) if (!b.contains(value)) result.insert(value);
  return result;
}

'),
('cpp','rcx::set_subset',1,'helper','template <class Set>
bool set_subset(const Set& a, const Set& b) {
  for (const auto& value : a) if (!b.contains(value)) return false;
  return true;
}

'),
('cpp','rcx::repeat',1,'helper','}  // namespace rcx
#include <stdexcept>
#include <string>
namespace rcx {
inline std::string repeat(const std::string& text, int count) {
  if (count < 0) throw std::invalid_argument("negative repeat count");
  std::string result;
  for (int i = 0; i < count; ++i) result += text;
  return result;
}

'),
('java','RcxRt.java',1,'head','package rcx;

import java.util.HashSet;
import java.util.Objects;
import java.util.Set;

public final class RcxRt {
    private RcxRt() {}

'),
('java','RcxRt.java',1,'tail','}
'),
('java','rcx.RcxRt.union',1,'helper','    public static <T> Set<T> union(Set<T> a, Set<T> b) {
        Set<T> result = new HashSet<>(a);
        result.addAll(b);
        return result;
    }

'),
('java','rcx.RcxRt.intersect',1,'helper','    public static <T> Set<T> intersect(Set<T> a, Set<T> b) {
        Set<T> result = new HashSet<>(a);
        result.retainAll(b);
        return result;
    }

'),
('java','rcx.RcxRt.difference',1,'helper','    public static <T> Set<T> difference(Set<T> a, Set<T> b) {
        Set<T> result = new HashSet<>(a);
        result.removeAll(b);
        return result;
    }

'),
('java','rcx.RcxRt.contains',1,'helper','    public static <T> boolean contains(T[] array, T value) {
        for (T item : array) if (Objects.equals(item, value)) return true;
        return false;
    }
    public static boolean contains(int[] array, int value) {
        for (int item : array) if (item == value) return true;
        return false;
    }
    public static boolean contains(byte[] array, byte value) {
        for (byte item : array) if (item == value) return true;
        return false;
    }
    public static boolean contains(short[] array, short value) {
        for (short item : array) if (item == value) return true;
        return false;
    }
    public static boolean contains(char[] array, char value) {
        for (char item : array) if (item == value) return true;
        return false;
    }
    public static boolean contains(float[] array, float value) {
        for (float item : array) if (item == value) return true;
        return false;
    }
    public static boolean contains(long[] array, long value) {
        for (long item : array) if (item == value) return true;
        return false;
    }
    public static boolean contains(double[] array, double value) {
        for (double item : array) if (item == value) return true;
        return false;
    }
    public static boolean contains(boolean[] array, boolean value) {
        for (boolean item : array) if (item == value) return true;
        return false;
    }

'),
('ts','rcx_rt.ts',1,'head',''),
('ts','rcx_rt.ts',1,'tail',''),
('py','rcx_rt.py',1,'head',''),
('py','rcx_rt.py',1,'tail','');

-- PHP: опора только для методов, которых нет одной строкой (удаление из массива и поиск позиции).
REPLACE INTO rcx_runtime (lang,name,version,part,text) VALUES
('php','RcxRt.php',1,'head','<?php

declare(strict_types=1);

namespace Rcx;

'),
('php','RcxRt.php',1,'tail',''),
('php','RcxRt.php',1,'helper','final class RcxRt
{
    public static function mapDel(array &$map, int|string $key): bool
    {
        if (!array_key_exists($key, $map)) {
            return false;
        }
        unset($map[$key]);
        return true;
    }

    public static function setDel(array &$set, int|string $value): bool
    {
        if (!array_key_exists($value, $set)) {
            return false;
        }
        unset($set[$value]);
        return true;
    }

    public static function listIndex(array $list, mixed $value): int
    {
        $index = array_search($value, $list, true);
        return $index === false ? -1 : (int)$index;
    }

    public static function listRemove(array &$list, int $index): mixed
    {
        $removed = array_splice($list, $index, 1);
        return $removed[0] ?? null;
    }

    public static function strIndex(string $text, string $needle): int
    {
        $index = mb_strpos($text, $needle, 0, "UTF-8");
        return $index === false ? -1 : $index;
    }

    public static function setSubset(array $set, array $other): bool
    {
        foreach ($set as $value => $_) {
            if (!array_key_exists($value, $other)) {
                return false;
            }
        }
        return true;
    }
}
');

-- C++ старше C++20: вставки в строки через ostringstream вместо std::format.
REPLACE INTO rcx_runtime (lang,name,version,part,text) VALUES
('cpp','rcx::str',1,'helper','}  // namespace rcx
#include <sstream>
#include <string>
namespace rcx {
inline std::string str(const std::string& value) { return value; }
inline std::string str(const char* value) { return std::string(value); }
inline std::string str(bool value) { return value ? "true" : "false"; }
template <class T>
std::string str(const T& value) {
  std::ostringstream stream;
  stream << value;
  return stream.str();
}

');
