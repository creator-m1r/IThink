add_executable(al129_vertical_slice main.cpp)
target_compile_options(al129_vertical_slice PRIVATE
    $<$<CXX_COMPILER_ID:GNU,Clang>:-Wall;-Wextra;-Wpedantic;-Wconversion;-Wsign-conversion>
)

add_test(NAME al129_vertical_slice COMMAND al129_vertical_slice)
