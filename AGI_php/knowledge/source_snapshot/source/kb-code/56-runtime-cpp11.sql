-- Опора C++11/14: без std::optional, structured bindings и contains.
-- Генератор берёт эти строки для стандартов ниже C++17; выше — версию 1 из 55-runtime.sql.
REPLACE INTO rcx_runtime (lang,name,version,part,text) VALUES
('cpp','rcx_rt.h',11,'head','// Опора МИР RCX, версия 11 (C++11). Создано автоматически, не править.
#pragma once

namespace rcx {

template <class T>
class optional {
 public:
  optional() : has_(false), value_() {}
  optional(const T& value) : has_(true), value_(value) {}
  optional& operator=(const T& value) { has_ = true; value_ = value; return *this; }
  explicit operator bool() const { return has_; }
  bool has_value() const { return has_; }
  const T& value() const { return value_; }
  T& value() { return value_; }
  T value_or(const T& fallback) const { return has_ ? value_ : fallback; }
  const T* operator->() const { return &value_; }
  T* operator->() { return &value_; }
  const T& operator*() const { return value_; }
  T& operator*() { return value_; }
 private:
  bool has_;
  T value_;
};

template <class T>
optional<T> make_optional(const T& value) { return optional<T>(value); }

'),
('cpp','rcx_rt.h',11,'tail','}  // namespace rcx
'),
('cpp','rcx::get',11,'helper','}  // namespace rcx
namespace rcx {
template <class Map, class Key>
optional<typename Map::mapped_type> get(const Map& map, const Key& key) {
  typename Map::const_iterator it = map.find(key);
  if (it == map.end()) return optional<typename Map::mapped_type>();
  return optional<typename Map::mapped_type>(it->second);
}

'),
('cpp','rcx::index',11,'helper','}  // namespace rcx
#include <algorithm>
#include <iterator>
#include <string>
namespace rcx {
template <class Container, class Value>
int index(const Container& items, const Value& value) {
  typename Container::const_iterator it = std::find(items.begin(), items.end(), value);
  return it == items.end() ? -1 : static_cast<int>(std::distance(items.begin(), it));
}
inline int index(const std::string& text, const std::string& value) {
  std::string::size_type pos = text.find(value);
  return pos == std::string::npos ? -1 : static_cast<int>(pos);
}
inline int index(const std::string& text, const char* value) {
  return index(text, std::string(value));
}
inline int index(const std::string& text, char value) {
  std::string::size_type pos = text.find(value);
  return pos == std::string::npos ? -1 : static_cast<int>(pos);
}

'),
('cpp','rcx::remove_at',11,'helper','template <class List>
typename List::value_type remove_at(List& items, int index) {
  typename List::value_type value = items.at(index);
  items.erase(items.begin() + index);
  return value;
}

'),
('cpp','rcx::keys',11,'helper','}  // namespace rcx
#include <unordered_set>
namespace rcx {
template <class Map>
std::unordered_set<typename Map::key_type> keys(const Map& map) {
  std::unordered_set<typename Map::key_type> result;
  for (typename Map::const_iterator it = map.begin(); it != map.end(); ++it) result.insert(it->first);
  return result;
}

'),
('cpp','rcx::values',11,'helper','}  // namespace rcx
#include <vector>
namespace rcx {
template <class Map>
std::vector<typename Map::mapped_type> values(const Map& map) {
  std::vector<typename Map::mapped_type> result;
  for (typename Map::const_iterator it = map.begin(); it != map.end(); ++it) result.push_back(it->second);
  return result;
}

'),
('cpp','rcx::lower',11,'helper','}  // namespace rcx
#include <algorithm>
#include <cctype>
#include <string>
namespace rcx {
inline std::string lower(std::string text) {
  std::transform(text.begin(), text.end(), text.begin(), [](unsigned char c) { return static_cast<char>(std::tolower(c)); });
  return text;
}

'),
('cpp','rcx::upper',11,'helper','}  // namespace rcx
#include <algorithm>
#include <cctype>
#include <string>
namespace rcx {
inline std::string upper(std::string text) {
  std::transform(text.begin(), text.end(), text.begin(), [](unsigned char c) { return static_cast<char>(std::toupper(c)); });
  return text;
}

'),
('cpp','rcx::trim',11,'helper','}  // namespace rcx
#include <cctype>
#include <string>
namespace rcx {
inline std::string trim(const std::string& text) {
  std::string::size_type first = text.find_first_not_of(" \t\n\r\f\v");
  if (first == std::string::npos) return "";
  return text.substr(first, text.find_last_not_of(" \t\n\r\f\v") - first + 1);
}

'),
('cpp','rcx::replace',11,'helper','}  // namespace rcx
#include <string>
namespace rcx {
inline std::string replace(std::string text, const std::string& from, const std::string& to) {
  if (from.empty()) {
    std::string result = to;
    for (std::string::size_type i = 0; i < text.size(); ++i) { result += text[i]; result += to; }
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
('cpp','rcx::split',11,'helper','}  // namespace rcx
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
('cpp','rcx::slice',11,'helper','}  // namespace rcx
#include <stdexcept>
namespace rcx {
template <class List>
List slice(const List& items, int start, int end) {
  if (start < 0 || end < start || static_cast<typename List::size_type>(end) > items.size())
    throw std::out_of_range("invalid slice bounds");
  return List(items.begin() + start, items.begin() + end);
}

'),
('cpp','rcx::set_union',11,'helper','template <class Set>
Set set_union(const Set& a, const Set& b) {
  Set result = a;
  result.insert(b.begin(), b.end());
  return result;
}

'),
('cpp','rcx::set_intersect',11,'helper','template <class Set>
Set set_intersect(const Set& a, const Set& b) {
  Set result;
  for (typename Set::const_iterator it = a.begin(); it != a.end(); ++it) if (b.find(*it) != b.end()) result.insert(*it);
  return result;
}

'),
('cpp','rcx::set_difference',11,'helper','template <class Set>
Set set_difference(const Set& a, const Set& b) {
  Set result;
  for (typename Set::const_iterator it = a.begin(); it != a.end(); ++it) if (b.find(*it) == b.end()) result.insert(*it);
  return result;
}

'),
('cpp','rcx::set_subset',11,'helper','template <class Set>
bool set_subset(const Set& a, const Set& b) {
  for (typename Set::const_iterator it = a.begin(); it != a.end(); ++it) if (b.find(*it) == b.end()) return false;
  return true;
}

'),
('cpp','rcx::repeat',11,'helper','}  // namespace rcx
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
('cpp','rcx::str',11,'helper','}  // namespace rcx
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
