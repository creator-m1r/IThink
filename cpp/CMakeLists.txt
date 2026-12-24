cmake_minimum_required(VERSION 3.20)
project(IThink LANGUAGES CXX)

set(CMAKE_CXX_STANDARD 20)
set(CMAKE_CXX_STANDARD_REQUIRED ON)
set(CMAKE_CXX_EXTENSIONS OFF)

add_executable(ithink_runtime src/main.cpp)
target_compile_options(ithink_runtime PRIVATE
    $<$<CXX_COMPILER_ID:GNU,Clang>:-Wall;-Wextra;-Wpedantic>
)

enable_testing()
add_subdirectory(experiments/al129_vertical_slice)
add_subdirectory(experiments/al129_hypothesis_discrimination)
add_subdirectory(experiments/al129_information_design)
add_subdirectory(experiments/al176_online_changepoint)
add_subdirectory(experiments/al560_cycle_checkpoint)
add_subdirectory(experiments/al560_cycle_iteration)
